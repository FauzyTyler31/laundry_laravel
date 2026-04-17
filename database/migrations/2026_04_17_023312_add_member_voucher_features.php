<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom is_member ke tabel customers
        Schema::table('customers', function (Blueprint $table) {
            $table->boolean('is_member')->default(false)->after('alamat')
                  ->comment('true = customer adalah member (dapat diskon 5%)');
        });

        // Tambah kolom diskon dan kode_voucher ke tabel transaksis
        Schema::table('transaksis', function (Blueprint $table) {
            $table->string('kode_voucher', 50)->nullable()->after('catatan')
                  ->comment('Kode voucher yang digunakan (diskon 10%)');
            $table->decimal('diskon', 12, 2)->default(0)->after('pajak')
                  ->comment('Nilai nominal diskon yang diberikan');
            $table->decimal('persen_diskon', 5, 2)->default(0)->after('diskon')
                  ->comment('Persentase diskon: 5=member, 10=voucher, 15=keduanya');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn('is_member');
        });

        Schema::table('transaksis', function (Blueprint $table) {
            $table->dropColumn(['kode_voucher', 'diskon', 'persen_diskon']);
        });
    }
};
