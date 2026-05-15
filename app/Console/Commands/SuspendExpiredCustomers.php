<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Customer;

class SuspendExpiredCustomers extends Command
{
    protected $signature =
        'customers:suspend-expired';

    protected $description =
        'Suspend expired ISP customers';

    public function handle()
    {
        $customers = Customer::where(
            'status',
            'active'
        )
        ->whereNotNull('expires_at')
        ->where(
            'expires_at',
            '<',
            now()
        )
        ->get();

        foreach($customers as $customer)
        {
            $customer->update([

                'status' => 'suspended',
            ]);
        }

        $this->info(
            'Expired customers suspended successfully'
        );
    }
}