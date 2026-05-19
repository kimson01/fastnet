<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Models\Voucher;
use App\Models\PppoePackage;
use App\Services\MikroTikService;

class FullMikrotikSync extends Command
{
    protected $signature =
        'fastnet:full-sync';

    protected $description =
        'Rebuild MikroTik users and profiles from FastNet DB';

    public function handle()
    {
        if (
    setting(
        'disable_all_syncs'
    )
)
{
    $this->error(

        'Sync engine disabled'

    );

    return Command::FAILURE;
}
        $mikrotik = new MikroTikService();

        /*
        |--------------------------------------------------------------------------
        | ROUTER CONNECTION CHECK
        |--------------------------------------------------------------------------
        */
if(setting('disable_all_syncs'))
{
    $this->error(
        'Sync engine disabled'
    );

    return;
}
        if (!$mikrotik->connected()) {

            $this->error(
                'MikroTik router offline'
            );

            return Command::FAILURE;
        }

        /*
        |--------------------------------------------------------------------------
        | EXISTING ROUTER PROFILES
        |--------------------------------------------------------------------------
        */

        $existingProfiles = collect(

            $mikrotik->pppProfiles()

        )->pluck('name')->toArray();

        /*
        |--------------------------------------------------------------------------
        | EXISTING PPP SECRETS
        |--------------------------------------------------------------------------
        */

        $routerSecrets = collect(

            $mikrotik->pppoeSecrets()

        )->pluck('name')->toArray();

        /*
        |--------------------------------------------------------------------------
        | EXISTING HOTSPOT USERS
        |--------------------------------------------------------------------------
        */

        $routerHotspotUsers = collect(

            $mikrotik->hotspotUsers()

        )->pluck('name')->toArray();

        /*
        |--------------------------------------------------------------------------
        | REBUILD BANDWIDTH PROFILES
        |--------------------------------------------------------------------------
        */

        $packages = PppoePackage::with(
            'bandwidthRule'
        )->get();

        foreach($packages as $package)
        {
            /*
            |--------------------------------------------------------------------------
            | SKIP EXISTING PROFILE
            |--------------------------------------------------------------------------
            */

            if (
                in_array(
                    $package->mikrotik_profile,
                    $existingProfiles
                )
            )
            {
                $this->info(

                    'Profile exists: ' .

                    $package->mikrotik_profile

                );

                continue;
            }

            try {

                $mikrotik->createPppProfile(

                    $package->mikrotik_profile,

                    $package
                        ->bandwidthRule
                        ->mikrotik_rate

                );

                $this->info(

                    'Profile synced: ' .

                    $package->mikrotik_profile

                );

            } catch (\Exception $e) {

                $this->error(

                    'Profile failed: ' .

                    $package->mikrotik_profile

                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | PPPoE CUSTOMERS
        |--------------------------------------------------------------------------
        */

        $customers = Customer::with(
            'pppoePackage'
        )

        ->where(
            'status',
            'active'
        )

        ->where(
            'pppoe_active',
            true
        )

        ->get();

        foreach($customers as $customer)
        {
            /*
            |--------------------------------------------------------------------------
            | SKIP EXISTING PPP SECRET
            |--------------------------------------------------------------------------
            */

            if (
                in_array(
                    $customer->username,
                    $routerSecrets
                )
            )
            {
                $this->info(

                    'PPPoE exists: ' .

                    $customer->username

                );

                continue;
            }

            try {

                $mikrotik->createPppoeSecret(

                    $customer->username,

                    $customer->password,

                    $customer
                        ->pppoePackage
                        ->mikrotik_profile

                );

                $customer->update([

                    'mikrotik_synced' => true,

                    'sync_status' => 'synced',

                    'sync_error' => null

                ]);

                $this->info(

                    'PPPoE synced: ' .

                    $customer->username

                );

            } catch (\Exception $e) {

                $customer->update([

                    'sync_status' => 'failed',

                    'sync_error' => $e->getMessage()

                ]);

                $this->error(

                    $customer->username .
                    ' failed'

                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | HOTSPOT VOUCHERS
        |--------------------------------------------------------------------------
        */

        $vouchers = Voucher::with(
            'package'
        )

        ->whereNull(
            'used_at'
        )

        ->get();

        foreach($vouchers as $voucher)
        {
            /*
            |--------------------------------------------------------------------------
            | SKIP EXISTING HOTSPOT USER
            |--------------------------------------------------------------------------
            */

            if (
                in_array(
                    $voucher->code,
                    $routerHotspotUsers
                )
            )
            {
                $this->info(

                    'Voucher exists: ' .

                    $voucher->code

                );

                continue;
            }

            try {

                $mikrotik->createVoucher(

                    $voucher->code,

                    $voucher->package
                        ->mikrotik_profile,

                    $voucher->package
                        ->duration_hours . 'h'

                );

                $voucher->update([

                    'mikrotik_synced' => true,

                    'sync_status' => 'synced',

                    'sync_error' => null

                ]);

                $this->info(

                    'Voucher synced: ' .

                    $voucher->code

                );

            } catch (\Exception $e) {

                $voucher->update([

                    'sync_status' => 'failed',

                    'sync_error' => $e->getMessage()

                ]);

                $this->error(

                    $voucher->code .
                    ' failed'

                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | COMPLETE
        |--------------------------------------------------------------------------
        */

        $this->info(

            'FastNet full sync completed'

        );

        return Command::SUCCESS;
    }
}