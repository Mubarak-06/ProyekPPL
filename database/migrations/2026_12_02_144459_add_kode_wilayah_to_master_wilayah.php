<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['provinsi', 'kota', 'kecamatan', 'kelurahan'] as $nama) {
            Schema::table($nama, function (Blueprint $table) {
                $table->string('kode_wilayah', 20)
                    ->nullable()
                    ->unique();
            });
        }
    }

    public function down(): void
    {
        foreach (['kelurahan', 'kecamatan', 'kota', 'provinsi'] as $nama) {
            Schema::table($nama, function (Blueprint $table) {
                $table->dropUnique(['kode_wilayah']);
                $table->dropColumn('kode_wilayah');
            });
        }
    }
};