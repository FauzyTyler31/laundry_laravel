<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailTransaksi extends Model
{
    use HasFactory;

    protected $fillable = ['transaksi_id', 'jenis_service_id', 'berat_kg', 'harga_per_kg', 'subtotal'];

    protected function casts(): array
    {
        return [
            'berat_kg'    => 'decimal:2',
            'harga_per_kg' => 'decimal:2',
            'subtotal'    => 'decimal:2',
        ];
    }

    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class);
    }

    public function jenisService()
    {
        return $this->belongsTo(JenisService::class);
    }
}
