<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->string('kurir')->nullable()->after('total_harga'); // JNE, POS, TIKI
            $table->string('layanan_kurir')->nullable()->after('kurir'); // REG, YES, OKE
            $table->decimal('ongkos_kirim', 15, 2)->default(0)->after('layanan_kurir');
        });
    }

    public function down()
    {
        Schema::table('pemesanan', function (Blueprint $table) {
            $table->dropColumn(['kurir', 'layanan_kurir', 'ongkos_kirim']);
        });
    }
};
