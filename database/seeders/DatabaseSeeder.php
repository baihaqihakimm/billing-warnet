<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\Pc;
use App\Models\PcCategory;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@warnet.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Operator',
            'email' => 'petugas@warnet.test',
            'password' => Hash::make('password'),
            'role' => 'petugas',
        ]);

        $reguler = PcCategory::create([
            'nama_kategori' => 'Reguler',
            'tarif_per_jam' => 5000,
            'deskripsi' => 'Area terbuka untuk browsing, tugas, dan game ringan.',
        ]);

        $gaming = PcCategory::create([
            'nama_kategori' => 'Gaming',
            'tarif_per_jam' => 10000,
            'deskripsi' => 'PC spesifikasi tinggi dengan monitor 180Hz dan gear kompetitif.',
        ]);

        $vip = PcCategory::create([
            'nama_kategori' => 'VIP',
            'tarif_per_jam' => 15000,
            'deskripsi' => 'Ruangan privat ber-AC dengan kursi ergonomis dan performa maksimal.',
        ]);

        $pcs = [
            ['kode_pc' => 'REG-01', 'pc_category_id' => $reguler->id, 'spesifikasi' => 'Core i3-12100F, GTX 1650, RAM 16GB, Monitor 75Hz', 'status' => 'tersedia'],
            ['kode_pc' => 'REG-02', 'pc_category_id' => $reguler->id, 'spesifikasi' => 'Core i3-12100F, GTX 1650, RAM 16GB, Monitor 75Hz', 'status' => 'tersedia'],
            ['kode_pc' => 'REG-03', 'pc_category_id' => $reguler->id, 'spesifikasi' => 'Core i3-12100F, GTX 1650, RAM 16GB, Monitor 75Hz', 'status' => 'maintenance'],
            ['kode_pc' => 'GAM-01', 'pc_category_id' => $gaming->id, 'spesifikasi' => 'Core i5-13400F, RTX 4060, RAM 32GB, Monitor 180Hz', 'status' => 'tersedia'],
            ['kode_pc' => 'GAM-02', 'pc_category_id' => $gaming->id, 'spesifikasi' => 'Core i5-13400F, RTX 4060, RAM 32GB, Monitor 180Hz', 'status' => 'tersedia'],
            ['kode_pc' => 'GAM-03', 'pc_category_id' => $gaming->id, 'spesifikasi' => 'Core i5-13400F, RTX 4060, RAM 32GB, Monitor 180Hz', 'status' => 'tersedia'],
            ['kode_pc' => 'VIP-01', 'pc_category_id' => $vip->id, 'spesifikasi' => 'Core i7-13700F, RTX 4070, RAM 32GB, Monitor 240Hz', 'status' => 'tersedia'],
            ['kode_pc' => 'VIP-02', 'pc_category_id' => $vip->id, 'spesifikasi' => 'Core i7-13700F, RTX 4070, RAM 32GB, Monitor 240Hz', 'status' => 'tersedia'],
        ];

        foreach ($pcs as $pc) {
            Pc::create($pc);
        }

        $menus = [
            ['nama_menu' => 'Indomie Goreng Telur', 'kategori' => 'makanan', 'harga' => 10000, 'stok' => 25],
            ['nama_menu' => 'Indomie Kuah Telur', 'kategori' => 'makanan', 'harga' => 10000, 'stok' => 20],
            ['nama_menu' => 'Nasi Goreng', 'kategori' => 'makanan', 'harga' => 15000, 'stok' => 15],
            ['nama_menu' => 'Es Teh', 'kategori' => 'minuman', 'harga' => 4000, 'stok' => 40],
            ['nama_menu' => 'Kopi Hitam', 'kategori' => 'minuman', 'harga' => 5000, 'stok' => 30],
            ['nama_menu' => 'Air Mineral', 'kategori' => 'minuman', 'harga' => 4000, 'stok' => 35],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}
