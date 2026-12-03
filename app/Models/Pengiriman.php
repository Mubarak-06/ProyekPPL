<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengiriman extends Model
{
    public const DISIAPKAN = 'Disiapkan';
    public const SIAP = 'Siap Dikirim';
    public const PERJALANAN = 'Dalam Perjalanan';
    public const SAMPAI = 'Barang Sampai';
    public const DITERIMA = 'Diterima';

    protected $table = 'pengiriman';

    protected $fillable = [
        'pesanan_id',
        'nama_penerima',
        'nomor_telepon',
        'alamat_pengiriman',
        'ongkos_kirim',
        'status_pengiriman',
        'waktu_dikirim',
        'waktu_selesai',
        'ekspedisi',
        'layanan_ekspedisi',
        'nomor_resi',
        'estimasi_ekspedisi',
        'berat_gram',
        'rajaongkir_origin_id',
        'rajaongkir_destination_id',
        'simulasi_pengiriman',
    ];

    protected $casts = [
        'ongkos_kirim' => 'decimal:2',
        'waktu_dikirim' => 'datetime',
        'waktu_selesai' => 'datetime',
        'berat_gram' => 'integer',
        'simulasi_pengiriman' => 'boolean',
    ];

    public function menggunakanEkspedisi(): bool
    {
        return in_array($this->ekspedisi, ['JNE', 'JNT'], true);
    }

    public function namaEkspedisi(): string
    {
        return match ($this->ekspedisi) {
            'JNE' => 'JNE',
            'JNT' => 'J&T Express',
            default => 'Ekspedisi tidak tersedia',
        };
    }

    public function memilikiResi(): bool
    {
        return filled($this->nomor_resi);
    }

    public function tahap(): string
    {
        return $this->tahap_pengiriman ?? match ($this->status_pengiriman) {
            'Menunggu' => 'Belum Dikirim',
            'Diproses' => self::DISIAPKAN,
            'Dikirim' => self::PERJALANAN,
            'Selesai' => self::DITERIMA,
            'Ditolak' => 'Dibatalkan',
            default => $this->status_pengiriman,
        };
    }

    public function riwayat()
    {
        return $this->hasMany(RiwayatPengiriman::class)
            ->orderBy('id');
    }

    public function kendala()
    {
        return $this->hasMany(KendalaPengiriman::class)
            ->orderByDesc('id');
    }

    public function pesanan()
    {
        return $this->belongsTo(Pesanan::class, 'pesanan_id');
    }
}
