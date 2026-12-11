<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'midtrans_snap_token')) {
                $table->string('midtrans_snap_token')->nullable()->after('shipping_address');
            }
            if (! Schema::hasColumn('orders', 'midtrans_transaction_id')) {
                $table->string('midtrans_transaction_id')->nullable()->after('midtrans_snap_token');
            }
            if (! Schema::hasColumn('orders', 'payment_method')) {
                $table->string('payment_method')->nullable()->after('payment_method_simulation');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $columns = array_filter(
                ['midtrans_snap_token', 'midtrans_transaction_id', 'payment_method'],
                fn ($column) => Schema::hasColumn('orders', $column)
            );
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
