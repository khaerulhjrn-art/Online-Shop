<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Update role enum untuk tambah seller
            $table->enum('role', ['admin', 'seller', 'customer'])->default('customer')->change();
            $table->string('id_card_number')->nullable()->after('address'); // KTP
            $table->string('id_card_photo')->nullable()->after('id_card_number'); // Foto KTP
            $table->date('date_of_birth')->nullable()->after('id_card_photo');
            $table->enum('gender', ['male', 'female'])->nullable()->after('date_of_birth');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'customer'])->default('customer')->change();
            $table->dropColumn(['id_card_number', 'id_card_photo', 'date_of_birth', 'gender']);
        });
    }
};

