<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Models\Voucher;
use App\Services\MikroTikService;

class ReconcileRouterState extends Command
{
    protected $signature =
        'fastnet:reconcile-router';

    protected $description =
        'Reconcile MikroTik state with FastNet DB';

    public function handle()
    {
        if (
    setting(
        'disable_all_syncs'
    )
)
{
    $this->error(

        'Reconciliation disabled'

    );

    return Command::FAILURE;
}
        $mikrotik = new MikroTikService();

        /*
        |--------------------------------------------------------------------------
        | ROUTER OFFLINE
        |--------------------------------------------------------------------------
        */

        if (!$mikrotik->connected()) {

            $this->error(
                'Router offline'
            );

            return Command::FAILURE;
        }

        /*
        |--------------------------------------------------------------------------
        | FETCH ROUTER STATE
        |--------------------------------------------------------------------------
        */

        $routerSecrets = collect(

            $mikrotik->pppoeSecrets()

        )->pluck('name')->toArray();

        $routerHotspotUsers = collect(

            $mikrotik->hotspotUsers()

        )->pluck('name')->toArray();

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
            if (
                !in_array(
                    $customer->username,
                    $routerSecrets
                )
            )
            {
                try {

                    $mikrotik->createPppoeSecret(

                        $customer->username,

                        $customer->password,

                        $customer
                            ->pppoePackage
                            ->mikrotik_profile

                    );

                    $this->info(

                        'Recovered PPPoE: ' .

                        $customer->username

                    );

                } catch (\Exception $e) {

                    $this->error(

                        $customer->username .
                        ' failed'

                    );
                }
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
            if (
                !in_array(
                    $voucher->code,
                    $routerHotspotUsers
                )
            )
            {
                try {

                    $mikrotik->createVoucher(

                        $voucher->code,

                        $voucher->package
                            ->mikrotik_profile,

                        $voucher->package
                            ->duration_hours . 'h'

                    );

                    $this->info(

                        'Recovered Voucher: ' .

                        $voucher->code

                    );

                } catch (\Exception $e) {

                    $this->error(

                        $voucher->code .
                        ' failed'

                    );
                }
            }
        }

        $this->info(

            'Router reconciliation completed'

        );

        return Command::SUCCESS;
    }
}