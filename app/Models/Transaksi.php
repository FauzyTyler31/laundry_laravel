<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_transaksi', 'customer_id', 'user_id', 'tanggal_masuk',
        'estimasi_selesai', 'tanggal_ambil', 'total_harga', 'pajak',
        'diskon', 'persen_diskon', 'total_bayar', 'status', 'catatan',
        'operator_ambil_id', 'kode_voucher',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_masuk'     => 'date',
            'estimasi_selesai'  => 'date',
            'tanggal_ambil'     => 'date',
            'total_harga'       => 'decimal:2',
            'pajak'             => 'decimal:2',
            'diskon'            => 'decimal:2',
            'persen_diskon'     => 'decimal:2',
            'total_bayar'       => 'decimal:2',
        ];
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function operatorAmbil()
    {
        return $this->belongsTo(User::class, 'operator_ambil_id');
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class);
    }

    public function getStatusLabelAttribute(): string
    {
        return match((int)$this->status) {
            0 => 'Baru',
            1 => 'Proses',
            2 => 'Selesai',
            3 => 'Diambil',
            default => 'Unknown',
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match((int)$this->status) {
            0 => 'warning',
            1 => 'info',
            2 => 'success',
            3 => 'secondary',
            default => 'dark',
        };
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->kode_transaksi)) {
                $today  = date('Ymd');
                $prefix = 'TRX' . $today;
                // Ambil transaksi terakhir HARI INI saja
                $last   = static::where('kode_transaksi', 'like', $prefix . '%')
                                 ->latest('id')->first();
                // Ambil 4 digit terakhir sebagai nomor urut
                $number = $last ? ((int) substr($last->kode_transaksi, -4)) + 1 : 1;
                $model->kode_transaksi = $prefix . str_pad($number, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
