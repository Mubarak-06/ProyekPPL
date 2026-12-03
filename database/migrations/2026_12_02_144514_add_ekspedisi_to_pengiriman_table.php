<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengiriman', function (Blueprint $table) {
            $table->string('ekspedisi', 50)->nullable();
            $table->string('layanan_ekspedisi', 100)->nullable();
            $table->string('nomor_resi', 100)->nullable();
            $table->string('estimasi_ekspedisi', 100)->nullable();
            $table->unsignedInteger('berat_gram')->nullable();
            $table->unsignedBigInteger('rajaongkir_origin_id')->nullable();
            $table->unsignedBigInteger('rajaongkir_destination_id')->nullable();
            $table->boolean('simulasi_pengiriman')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('pengiriman', function (Blueprint $table) {
            $table->dropColumn([
                'ekspedisi',
                'layanan_ekspedisi',
                'nomor_resi',
                'estimasi_ekspedisi',
                'berat_gram',
                'rajaongkir_origin_id',
                'rajaongkir_destination_id',
                'simulasi_pengiriman',
            ]);
        });
    }
};