<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\JenisService;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Users
        User::create([
            'name'      => 'Super Administrator',
            'username'  => 'admin',
            'email'     => 'admin@laundrypro.com',
            'password'  => Hash::make('admin123'),
            'role'      => 'admin',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Operator Satu',
            'username'  => 'operator1',
            'email'     => 'operator1@laundrypro.com',
            'password'  => Hash::make('operator123'),
            'role'      => 'operator',
            'is_active' => true,
        ]);

        User::create([
            'name'      => 'Pimpinan Laundry',
            'username'  => 'pimpinan',
            'email'     => 'pimpinan@laundrypro.com',
            'password'  => Hash::make('pimpinan123'),
            'role'      => 'pimpinan',
            'is_active' => true,
        ]);

        // Jenis Service
        $services = [
            ['nama_service' => 'Cuci dan Gosok',    'harga_per_kg' => 5000,  'keterangan' => 'Layanan cuci dan gosok (setrika) pakaian per kg'],
            ['nama_service' => 'Cuci Saja',          'harga_per_kg' => 4500,  'keterangan' => 'Layanan cuci pakaian saja per kg'],
            ['nama_service' => 'Gosok Saja',         'harga_per_kg' => 5000,  'keterangan' => 'Layanan gosok (setrika) pakaian saja per kg'],
            ['nama_service' => 'Laundry Besar',      'harga_per_kg' => 7000,  'keterangan' => 'Selimut, karpet, mantel, sprei my love'],
        ];

        foreach ($services as $svc) {
            JenisService::create(array_merge($svc, ['is_active' => true]));
        }

        // Sample Customers
        $customers = [
            ['nama' => 'Budi Santoso',    'telepon' => '081234567890', 'alamat' => 'Jl. Merdeka No. 1, Jakarta'],
            ['nama' => 'Siti Rahayu',     'telepon' => '082345678901', 'alamat' => 'Jl. Sudirman No. 5, Jakarta'],
            ['nama' => 'Ahmad Fauzi',     'telepon' => '083456789012', 'alamat' => 'Jl. Gatot Subroto No. 10'],
            ['nama' => 'Dewi Lestari',    'telepon' => '084567890123', 'alamat' => 'Jl. HR Rasuna Said No. 3'],
            ['nama' => 'Rizky Pratama',   'telepon' => '085678901234', 'alamat' => 'Jl. Casablanca No. 7'],
        ];

        foreach ($customers as $cust) {
            Customer::create($cust);
        }
    }
}
