<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use App\Models\Menu;
use App\Models\Vendor;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class VendorSeeder extends Seeder
{
    public function run(): void
    {
        // ── Vendor 1: Bu Sari ─────────────────────────────────────────────────
        $vendor1 = Vendor::create([
            'name'        => 'Bu Sari',
            'email'       => 'sari@kantin.com',
            'password'    => Hash::make('password'),
            'stall_name'  => 'Warung Bu Sari',
            'description' => 'Masakan rumahan enak dan murah, cocok untuk makan siang!',
            'is_open'     => true,
        ]);

        $cat1 = MenuCategory::create(['vendor_id' => $vendor1->id, 'name' => 'Makanan Berat']);
        $cat2 = MenuCategory::create(['vendor_id' => $vendor1->id, 'name' => 'Minuman']);

        Menu::insert([
            ['vendor_id' => $vendor1->id, 'menu_category_id' => $cat1->id, 'name' => 'Nasi Goreng Spesial',  'price' => 15000, 'description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar',    'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor1->id, 'menu_category_id' => $cat1->id, 'name' => 'Mie Goreng',           'price' => 13000, 'description' => 'Mie goreng bumbu spesial',                             'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor1->id, 'menu_category_id' => $cat1->id, 'name' => 'Nasi Ayam Bakar',      'price' => 18000, 'description' => 'Ayam bakar dengan nasi putih dan lalapan',              'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor1->id, 'menu_category_id' => $cat1->id, 'name' => 'Nasi Pecel',           'price' => 12000, 'description' => 'Nasi pecel sayur segar dengan bumbu kacang',            'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor1->id, 'menu_category_id' => $cat2->id, 'name' => 'Es Teh Manis',         'price' => 5000,  'description' => null,                                                   'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor1->id, 'menu_category_id' => $cat2->id, 'name' => 'Es Jeruk',             'price' => 6000,  'description' => null,                                                   'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor1->id, 'menu_category_id' => $cat2->id, 'name' => 'Air Mineral',          'price' => 3000,  'description' => null,                                                   'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Vendor 2: Pak Joko ────────────────────────────────────────────────
        $vendor2 = Vendor::create([
            'name'        => 'Pak Joko',
            'email'       => 'joko@kantin.com',
            'password'    => Hash::make('password'),
            'stall_name'  => 'Kedai Pak Joko',
            'description' => 'Aneka jajanan dan minuman kekinian favorit mahasiswa.',
            'is_open'     => true,
        ]);

        $cat3 = MenuCategory::create(['vendor_id' => $vendor2->id, 'name' => 'Snack & Jajanan']);
        $cat4 = MenuCategory::create(['vendor_id' => $vendor2->id, 'name' => 'Minuman Kekinian']);

        Menu::insert([
            ['vendor_id' => $vendor2->id, 'menu_category_id' => $cat3->id, 'name' => 'Pisang Goreng',        'price' => 8000,  'description' => 'Pisang goreng crispy dengan saus coklat',              'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor2->id, 'menu_category_id' => $cat3->id, 'name' => 'Risol Mayo',           'price' => 5000,  'description' => '3 pcs risol isi mayo dan sayuran',                    'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor2->id, 'menu_category_id' => $cat3->id, 'name' => 'Tahu Crispy',          'price' => 7000,  'description' => 'Tahu goreng crispy dengan bumbu tabur',               'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor2->id, 'menu_category_id' => $cat3->id, 'name' => 'Cireng Isi',           'price' => 6000,  'description' => 'Cireng isi ayam keju, 4 pcs',                         'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor2->id, 'menu_category_id' => $cat4->id, 'name' => 'Matcha Latte',         'price' => 15000, 'description' => 'Matcha premium dengan susu segar',                    'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor2->id, 'menu_category_id' => $cat4->id, 'name' => 'Brown Sugar Milk Tea', 'price' => 17000, 'description' => 'Teh susu dengan gula aren',                           'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor2->id, 'menu_category_id' => $cat4->id, 'name' => 'Thai Tea',             'price' => 12000, 'description' => 'Thai tea original dengan susu kental manis',          'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        // ── Vendor 3: Mba Dewi ────────────────────────────────────────────────
        $vendor3 = Vendor::create([
            'name'        => 'Mba Dewi',
            'email'       => 'dewi@kantin.com',
            'password'    => Hash::make('password'),
            'stall_name'  => 'Pojok Mba Dewi',
            'description' => 'Spesialis bakso, soto, dan mi ayam. Kuah kaldu asli segar setiap hari!',
            'is_open'     => true,
        ]);

        $cat5 = MenuCategory::create(['vendor_id' => $vendor3->id, 'name' => 'Bakso & Mie']);
        $cat6 = MenuCategory::create(['vendor_id' => $vendor3->id, 'name' => 'Soto & Sup']);
        $cat7 = MenuCategory::create(['vendor_id' => $vendor3->id, 'name' => 'Minuman']);

        Menu::insert([
            ['vendor_id' => $vendor3->id, 'menu_category_id' => $cat5->id, 'name' => 'Bakso Biasa',          'price' => 14000, 'description' => 'Semangkuk bakso sapi dengan mi, tahu, dan kuah kaldu segar', 'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor3->id, 'menu_category_id' => $cat5->id, 'name' => 'Bakso Jumbo',          'price' => 18000, 'description' => 'Bakso ukuran besar dengan isian daging cincang',              'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor3->id, 'menu_category_id' => $cat5->id, 'name' => 'Mi Ayam Komplit',      'price' => 16000, 'description' => 'Mi ayam dengan ceker, bakso, dan pangsit goreng',             'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor3->id, 'menu_category_id' => $cat5->id, 'name' => 'Mi Ayam Biasa',        'price' => 13000, 'description' => 'Mi ayam original dengan topping ayam dan daun bawang',        'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor3->id, 'menu_category_id' => $cat6->id, 'name' => 'Soto Ayam',            'price' => 15000, 'description' => 'Soto ayam bening dengan nasi, telur, dan kerupuk',            'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor3->id, 'menu_category_id' => $cat6->id, 'name' => 'Sop Buntut',           'price' => 25000, 'description' => 'Sop buntut sapi dengan kuah bening gurih',                    'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor3->id, 'menu_category_id' => $cat7->id, 'name' => 'Es Teh Tawar',         'price' => 4000,  'description' => null,                                                          'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor3->id, 'menu_category_id' => $cat7->id, 'name' => 'Es Teh Manis',         'price' => 5000,  'description' => null,                                                          'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
            ['vendor_id' => $vendor3->id, 'menu_category_id' => $cat7->id, 'name' => 'Jeruk Hangat',         'price' => 7000,  'description' => 'Jeruk peras hangat segar',                                    'is_available' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);

        $this->command->info('✅ Seeder selesai! 3 vendor berhasil dibuat.');
        $this->command->info('   sari@kantin.com  / password  → Warung Bu Sari');
        $this->command->info('   joko@kantin.com  / password  → Kedai Pak Joko');
        $this->command->info('   dewi@kantin.com  / password  → Pojok Mba Dewi');
    }
}
