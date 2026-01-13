<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Role;
use App\Models\User;
use App\Models\Jenis;
use App\Models\Barang;
use App\Models\Satuan;
use App\Models\Customer;
use App\Models\Supplier;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        User::create([
            'name'      => 'Pemilik Toko',
            'email'     => 'pemiliktoko@gmail.com',
            'password'  => bcrypt('1234'),
            'role_id'   => 1
        ]);

        User::create([
            'name'      => 'Pegawai',
            'email'     => 'pegawai@gmail.com',
            'password'  => bcrypt('1234'),
            'role_id'   => 2
        ]);


        Role::create([
            'role'      => 'pemilik toko',
            'deskripsi' => 'Pemilik toko mengakses laporan, detail data barang, dan manajemen user/aktivitas'
        ]);

        Role::create([
            'role'      => 'pegawai',
            'deskripsi' => 'Pegawai mengelola data barang dan transaksi masuk/keluar serta melihat laporan stok'
        ]);

    }
}
