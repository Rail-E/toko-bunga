<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_telepon', 20)->nullable()->after('email');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->string('no_telepon', 20)->nullable()->after('total_harga');
            $table->dateTime('waktu_pengambilan')->nullable()->after('no_telepon');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('no_telepon');
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['no_telepon', 'waktu_pengambilan']);
        });
    }
};