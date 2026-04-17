<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            /**
             * member_discount_used:
             *   false = Diskon member 5% BELUM pernah digunakan (bisa dipakai)
             *   true  = Diskon member 5% SUDAH pernah digunakan (tidak bisa dipakai lagi)
             *
             * Field ini NULL jika customer bukan member (is_member = false).
             * Hanya di-set true saat transaksi pertama setelah jadi member berhasil disimpan.
             */
            $table->boolean('member_discount_used')
                  ->default(false)
                  ->after('is_member')
                  ->comment('true = diskon member 5% sudah pernah digunakan');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('member_discount_used');
        });
    }
};
