<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisService extends Model
{
    use HasFactory;

    protected $fillable = ['nama_service', 'harga_per_kg', 'keterangan', 'is_active'];

    protected function casts(): array
    {
        return [
            'harga_per_kg' => 'decimal:2',
            'is_active'    => 'boolean',
        ];
    }

    public function detailTransaksis()
    {
        return $this->hasMany(DetailTransaksi::class);
    }
}
