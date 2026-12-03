<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kelurahan', function (Blueprint $table) {
            $table->index(
                ['kecamatan_id', 'nama_kelurahan'],
                'idx_kelurahan_kecamatan_nama'
            );
        });

        Schema::table('kelurahan', function (Blueprint $table) {
            $table->dropUnique('kecamatan_id');
        });
    }

    public function down(): void
    {
        Schema::table('kelurahan', function (Blueprint $table) {
            $table->unique(
                ['kecamatan_id', 'nama_kelurahan'],
                'kecamatan_id'
            );
        });

        Schema::table('kelurahan', function (Blueprint $table) {
            $table->dropIndex('idx_kelurahan_kecamatan_nama');
        });
    }
};