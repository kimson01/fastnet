<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {

            $table->string('status')
                ->default('completed')
                ->change();

        });

        $duplicates = DB::table('payments')
            ->select('transaction_code')
            ->whereNotNull('transaction_code')
            ->groupBy('transaction_code')
            ->havingRaw('COUNT(*) > 1')
            ->exists();

        if (
            ! $duplicates &&
            ! $this->hasIndex('payments', 'payments_transaction_code_unique')
        ) {
            Schema::table('payments', function (Blueprint $table) {

                $table->unique(
                    'transaction_code',
                    'payments_transaction_code_unique'
                );

            });
        }
    }

    public function down(): void
    {
        if (
            $this->hasIndex('payments', 'payments_transaction_code_unique')
        ) {
            Schema::table('payments', function (Blueprint $table) {

                $table->dropUnique(
                    'payments_transaction_code_unique'
                );

            });
        }
    }

    protected function hasIndex(
        string $table,
        string $index
    ): bool {
        $connection = Schema::getConnection();
        $driver = $connection->getDriverName();
        $database = $connection->getDatabaseName();

        if (
            in_array($driver, ['mysql', 'mariadb'], true)
        ) {
            return DB::table('information_schema.statistics')
                ->where('table_schema', $database)
                ->where('table_name', $table)
                ->where('index_name', $index)
                ->exists();
        }

        if (
            $driver === 'sqlite'
        ) {
            return collect(
                DB::select('PRAGMA index_list(' . $table . ')')
            )->contains(
                'name',
                $index
            );
        }

        return false;
    }
};
