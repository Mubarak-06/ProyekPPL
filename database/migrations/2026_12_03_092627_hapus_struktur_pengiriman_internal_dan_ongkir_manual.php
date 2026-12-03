<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Pastikan tidak ada akun kurir internal yang tersisa.
        if (DB::table('users')->whereNotNull('slot_kurir')->exists()) {
            throw new \RuntimeException(
                'Migration dibatalkan. Masih terdapat akun kurir internal.'
            );
        }

        // Pastikan tidak ada data pengiriman lama yang akan kehilangan informasi.
        $pengirimanLama = DB::table('pengiriman')
            ->where(function ($query) {
                $query->whereNull('ekspedisi')
                    ->orWhereNotIn('ekspedisi', ['JNE', 'JNT'])
                    ->orWhereNotNull('kurir_id')
                    ->orWhereNotNull('estimasi_tanggal')
                    ->orWhereNotNull('estimasi_jam')
                    ->orWhereNotNull('penerima_aktual')
                    ->orWhereNotNull('foto_penyerahan')
                    ->orWhereNotNull('catatan_penyerahan')
                    ->orWhereNotNull('catatan_driver');
            })
            ->exists();

        if ($pengirimanLama) {
            throw new \RuntimeException(
                'Migration dibatalkan. Masih terdapat data pengiriman lama.'
            );
        }

        // Hapus foreign key kurir internal.
        Schema::table('pengiriman', function (Blueprint $table) {
            $table->dropForeign(['kurir_id']);
        });

        // Hapus index khusus kurir internal.
        Schema::table('pengiriman', function (Blueprint $table) {
            $table->dropIndex('pengiriman_kurir_id_tahap_kurir_index');
        });

        // Hapus kolom yang tidak digunakan lagi.
        Schema::table('pengiriman', function (Blueprint $table) {
            $table->dropColumn([
                'kurir_id',
                'estimasi_tanggal',
                'estimasi_jam',
                'penerima_aktual',
                'foto_penyerahan',
                'catatan_penyerahan',
                'catatan_driver',
            ]);
        });

        // Gunakan nama tahapan pengiriman yang lebih sesuai.
        if (in_array(DB::connection()->getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement(
                'ALTER TABLE pengiriman
         CHANGE COLUMN tahap_kurir tahap_pengiriman VARCHAR(30) NULL DEFAULT NULL'
            );
        } else {
            Schema::table('pengiriman', function (Blueprint $table) {
                $table->renameColumn(
                    'tahap_kurir',
                    'tahap_pengiriman'
                );
            });
        }

        // Hapus unique index akun kurir.
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_slot_kurir_unique');
        });

        // Hapus kolom peran kurir internal.
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('slot_kurir');
        });

        // Tarif pengiriman sekarang menggunakan RajaOngkir.
        Schema::dropIfExists('ongkir');
    }

    public function down(): void
    {
        throw new \RuntimeException(
            'Migration pembersihan pengiriman internal tidak dapat '
            . 'dikembalikan secara otomatis. Gunakan backup database.'
        );
    }
};
