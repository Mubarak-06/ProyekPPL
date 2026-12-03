<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kendala_pengiriman', function (Blueprint $table) {
            $table->dateTime('dilaporkan_at')->change();
        });

        Schema::table('riwayat_pengiriman', function (Blueprint $table) {
            $table->dateTime('terjadi_at')->change();
        });
    }

    public function down(): void
    {
        Schema::table('riwayat_pengiriman', function (Blueprint $table) {
            $table->timestamp('terjadi_at')
                ->useCurrent()
                ->change();
        });

        Schema::table('kendala_pengiriman', function (Blueprint $table) {
            $table->timestamp('dilaporkan_at')
                ->useCurrent()
                ->change();
        });
    }
};