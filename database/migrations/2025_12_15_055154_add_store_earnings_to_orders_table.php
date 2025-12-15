<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('admin_commission', 10, 2)->default(0)->after('total'); // Komisi admin (misal 5%)
            $table->decimal('store_earning', 10, 2)->default(0)->after('admin_commission'); // Pendapatan toko
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['admin_commission', 'store_earning']);
        });
    }
};
