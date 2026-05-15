<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Models\Voucher;

use App\Services\MikroTikService;

class DisableExpiredVouchers extends Command
{
    protected $signature =
        'vouchers:disable-expired';

    protected $description =
        'Disable expired hotspot vouchers';

    public function handle()
    {
        $mikrotik = new MikroTikService();

        $vouchers = Voucher::where(
            'status',
            'unused'
        )
        ->whereNotNull('expires_at')

        ->where(
            'expires_at',
            '<',
            now()
        )
        ->get();

        foreach($vouchers as $voucher)
        {
            /**
             * Disable hotspot user
             */
            $mikrotik->disableVoucher(
                $voucher->code
            );

            /**
             * Update voucher
             */
            $voucher->update([

                'status' => 'expired',
            ]);
        }

        $this->info(
            'Expired vouchers disabled successfully'
        );
    }
}