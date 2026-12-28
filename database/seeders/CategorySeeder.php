<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->truncate();

        $categories = [
            ['name' => 'Biskuit',              'icon' => '🍪', 'description' => 'Biskuit dan cookie kering'],
            ['name' => 'Wafer',                'icon' => '🧇', 'description' => 'Wafer berlapis krim'],
            ['name' => 'Coklat',               'icon' => '🍫', 'description' => 'Coklat batangan dan permen coklat'],
            ['name' => 'Permen',               'icon' => '🍬', 'description' => 'Permen dan candy'],
            ['name' => 'Keripik',              'icon' => '🥔', 'description' => 'Keripik dan snack gurih renyah'],
            ['name' => 'Kacang',               'icon' => '🥜', 'description' => 'Kacang-kacangan dan biji-bijian'],
            ['name' => 'Roti',                 'icon' => '🍞', 'description' => 'Roti, bun, dan pastri'],
            ['name' => 'Kue',                  'icon' => '🎂', 'description' => 'Kue dan cake'],
            ['name' => 'Kue Tradisional',      'icon' => '🍡', 'description' => 'Kue dan jajanan tradisional Indonesia'],
            ['name' => 'Es Krim',              'icon' => '🍦', 'description' => 'Es krim dan frozen dessert'],
            ['name' => 'Cokelat',              'icon' => '🍫', 'description' => 'Produk cokelat (alias)'],
            ['name' => 'Gorengan',             'icon' => '🍟', 'description' => 'Gorengan dan snack digoreng'],
            ['name' => 'Mie Instan',           'icon' => '🍜', 'description' => 'Mie instan dan produk sejenis'],
            ['name' => 'Sereal & Oat',         'icon' => '🥣', 'description' => 'Sereal sarapan dan oatmeal'],
            ['name' => 'Produk Susu',          'icon' => '🥛', 'description' => 'Keju, mentega, dan produk turunan susu'],
            ['name' => 'Yogurt',               'icon' => '🍶', 'description' => 'Yogurt dan produk fermentasi susu'],
            ['name' => 'Produk Oles',          'icon' => '🫙',  'description' => 'Selai, madu, dan produk oles lainnya'],
            ['name' => 'Buah Kering',          'icon' => '🍇', 'description' => 'Buah yang dikeringkan atau di-dehydrate'],
            ['name' => 'Buah Segar',           'icon' => '🍎', 'description' => 'Buah segar'],
            ['name' => 'Snack Sehat',          'icon' => '🥗', 'description' => 'Snack dengan kandungan gizi lebih baik'],
            ['name' => 'Makanan Ringan',       'icon' => '🍿', 'description' => 'Makanan ringan umum'],
            ['name' => 'Minuman Bersoda',      'icon' => '🥤', 'description' => 'Minuman bersoda dan soft drink'],
            ['name' => 'Minuman Susu',         'icon' => '🥛', 'description' => 'Susu cair dan minuman berbasis susu'],
            ['name' => 'Minuman Teh',          'icon' => '🍵', 'description' => 'Teh kemasan dan minuman teh'],
            ['name' => 'Minuman Kopi',         'icon' => '☕',  'description' => 'Kopi kemasan dan minuman berbasis kopi'],
            ['name' => 'Minuman Kesehatan',    'icon' => '💊', 'description' => 'Minuman vitamin, isotonik, dan suplemen'],
            ['name' => 'Minuman Perasa',       'icon' => '🍹', 'description' => 'Minuman rasa buah dan serbuk'],
            ['name' => 'Minuman Sereal',       'icon' => '🥣', 'description' => 'Minuman berbasis sereal atau biji-bijian'],
            ['name' => 'Minuman Kekinian',     'icon' => '🧋', 'description' => 'Bubble tea, kopi kekinian, dll'],
            ['name' => 'Minuman Tradisional',  'icon' => '🍶', 'description' => 'Minuman tradisional Indonesia'],
            ['name' => 'Jus Buah',             'icon' => '🧃', 'description' => 'Jus dan nektar buah'],
            ['name' => 'Energy Drink',         'icon' => '⚡',  'description' => 'Minuman berenergi'],
        ];

        $now = now();
        $rows = array_map(fn($c) => [
            'name'        => $c['name'],
            'slug'        => Str::slug($c['name']),
            'icon'        => $c['icon'],
            'description' => $c['description'],
            'is_active'   => true,
            'created_at'  => $now,
            'updated_at'  => $now,
        ], $categories);

        DB::table('categories')->insert($rows);

        $this->command->info('Done' . count($rows) . ' kategori berhasil di-seed!');
    }
}
