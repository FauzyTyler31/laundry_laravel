<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_customer',
        'nama',
        'telepon',
        'alamat',
        'is_member',
        'member_discount_used',   // apakah diskon 5% pertama member sudah dipakai
    ];

    protected $casts = [
        'is_member'            => 'boolean',
        'member_discount_used' => 'boolean',
    ];

    // ── Relationships ────────────────────────────────────────────

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    // ── Business Logic Helpers ───────────────────────────────────

    /**
     * Cek apakah customer BERHAK mendapat diskon member 5%.
     * Syarat: is_member = true DAN member_discount_used = false
     */
    public function isMemberDiscountEligible(): bool
    {
        return $this->is_member && !$this->member_discount_used;
    }

    /**
     * Tandai bahwa diskon member sudah digunakan.
     * Dipanggil setelah transaksi pertama sebagai member berhasil tersimpan.
     */
    public function markMemberDiscountUsed(): void
    {
        $this->update(['member_discount_used' => true]);
    }

    // ── Auto-generate kode_customer ──────────────────────────────

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->kode_customer)) {
                $last   = static::latest('id')->first();
                $number = $last ? ((int) substr($last->kode_customer, 4)) + 1 : 1;
                $model->kode_customer = 'CUST' . str_pad($number, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
