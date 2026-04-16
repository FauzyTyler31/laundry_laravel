<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            // Kolom pajak: menyimpan nilai pajak 10%
            $table->decimal('pajak', 12, 2)->default(0)->after('total_harga');
            // Kolom total_bayar: total_harga + pajak (yang harus dibayar customer)
            $table->decimal('total_bayar', 12, 2)->default(0)->after('pajak');
        });

        // Update data lama: isi pajak & total_bayar berdasarkan total_harga yang sudah ada
        \DB::table('transaksis')->get()->each(function ($trx) {
            $pajak      = round($trx->total_harga * 0.10, 2);
            $totalBayar = $trx->total_harga + $pajak;
            \DB::table('transaksis')->where('id', $trx->id)->update([
                'pajak'       => $pajak,
                'total_bayar' => $totalBayar,
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn(['pajak', 'total_bayar']);
        });
    }
};
