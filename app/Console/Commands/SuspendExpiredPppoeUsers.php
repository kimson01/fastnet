<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Customer;
use App\Services\MikroTikService;

class SuspendExpiredPppoeUsers extends Command
{
    protected $signature =
        'fastnet:suspend-expired';

    protected $description =
        'Suspend expired PPPoE customers';

    public function handle()
    {
        if (
    setting(
        'freeze_expiry_engine'
    )
)
{
    $this->warn(

        'Expiry engine frozen'

    );

    return;
}
        $expiredCustomers = Customer::where(

            'pppoe_active',
            true

        )

        ->where(

            'expires_at',
            '<',
            now()

        )

        ->get();

        $mikrotik = new MikroTikService();

        foreach($expiredCustomers as $customer)
        {
            try {

                /*
                |--------------------------------------------------------------------------
                | DISABLE SECRET
                |--------------------------------------------------------------------------
                */

                $mikrotik->disablePppoeSecret(

                    $customer->username

                );
if(setting('freeze_expiry_engine'))
{
    return;
}
                /*
                |--------------------------------------------------------------------------
                | UPDATE DB
                |--------------------------------------------------------------------------
                */

                $customer->update([

                    'status' => 'inactive',

                    'pppoe_active' => false

                ]);

                /*
                |--------------------------------------------------------------------------
                | LOG
                |--------------------------------------------------------------------------
                */

                logActivity(

                    'PPPoE Suspended',

                    'Auto suspended expired PPPoE customer: ' .

                    $customer->full_name

                );

                $this->info(

                    'Suspended: ' .

                    $customer->username

                );

            } catch (\Exception $e) {

                $this->error(

                    $e->getMessage()

                );
            }
        }

        return Command::SUCCESS;
    }
}