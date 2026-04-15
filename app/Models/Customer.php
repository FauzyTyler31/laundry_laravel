<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = ['kode_customer', 'nama', 'telepon', 'alamat'];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->kode_customer)) {
                $last = static::latest('id')->first();
                $number = $last ? ((int) substr($last->kode_customer, 4)) + 1 : 1;
                $model->kode_customer = 'CUST' . str_pad($number, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
