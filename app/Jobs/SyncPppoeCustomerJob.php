<?php

namespace App\Jobs;

use App\Models\Customer;
use App\Services\MikroTikService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class SyncPppoeCustomerJob implements ShouldQueue
{
    use Queueable;

    protected $customer;

    public function __construct(Customer $customer)
    {
        $this->customer = $customer;
    }

    public function handle(): void
    {
        $mikrotik = new MikroTikService();

        $mikrotik->createPppoeSecret(

            $this->customer->username,

            $this->customer->password,

            $this->customer
                ->pppoePackage
                ->mikrotik_profile

        );

        $this->customer->update([

            'mikrotik_synced' => true

        ]);
    }
}