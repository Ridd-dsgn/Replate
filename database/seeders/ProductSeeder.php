<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $merchants = User::whereIn('email', [
            'merchant@replate.test',
            'merchant2@replate.test',
        ])->get()->keyBy('email');

        $categories = Category::pluck('id', 'name');

        $items = [
            // ---- Roti Senja Bakery ----
            [
                'merchant' => 'merchant@replate.test',
                'category' => 'Roti & Kue',
                'name' => 'Roti Tawar Gandum',
                'description' => 'Roti tawar gandum utuh dari produksi pagi, tekstur masih lembut.',
                'normal_price' => 18000,
                'surplus_price' => 9000,
                'stock' => 12,
                'pickup_deadline' => now()->addHours(6),
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'merchant' => 'merchant@replate.test',
                'category' => 'Roti & Kue',
                'name' => 'Croissant Cokelat',
                'description' => 'Croissant berlapis dengan isian cokelat, paling nikmat dimakan hari ini.',
                'normal_price' => 25000,
                'surplus_price' => 15000,
                'stock' => 8,
                'pickup_deadline' => now()->addHours(5),
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'merchant' => 'merchant@replate.test',
                'category' => 'Roti & Kue',
                'name' => 'Donat Mini Isi 6',
                'description' => 'Enam donat mini dengan topping gula halus dan cokelat.',
                'normal_price' => 30000,
                'surplus_price' => 21000,
                'stock' => 5,
                'pickup_deadline' => now()->addDay(),
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                // Stok habis: tidak boleh tampil di katalog.
                'merchant' => 'merchant@replate.test',
                'category' => 'Roti & Kue',
                'name' => 'Brownies Kukus Potong',
                'description' => 'Brownies kukus potong, cokelat pekat.',
                'normal_price' => 20000,
                'surplus_price' => 8000,
                'stock' => 0,
                'pickup_deadline' => now()->addHours(8),
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                // Deadline sudah lewat: tidak boleh tampil di katalog.
                'merchant' => 'merchant@replate.test',
                'category' => 'Roti & Kue',
                'name' => 'Roti Sobek Keju',
                'description' => 'Roti sobek dengan taburan keju.',
                'normal_price' => 22000,
                'surplus_price' => 11000,
                'stock' => 6,
                'pickup_deadline' => now()->subHours(2),
                'status' => Product::STATUS_ACTIVE,
            ],

            // ---- Warung Kenyang ----
            [
                'merchant' => 'merchant2@replate.test',
                'category' => 'Makanan Berat',
                'name' => 'Nasi Ayam Bakar Komplit',
                'description' => 'Nasi, ayam bakar, lalapan, dan sambal. Dimasak hari ini.',
                'normal_price' => 28000,
                'surplus_price' => 17000,
                'stock' => 10,
                'pickup_deadline' => now()->addHours(4),
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'merchant' => 'merchant2@replate.test',
                'category' => 'Minuman',
                'name' => 'Es Teh Manis Botol 500 ml',
                'description' => 'Teh manis dalam botol 500 ml, simpan di tempat dingin.',
                'normal_price' => 8000,
                'surplus_price' => 5000,
                'stock' => 20,
                'pickup_deadline' => now()->addDay(),
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'merchant' => 'merchant2@replate.test',
                'category' => 'Camilan',
                'name' => 'Keripik Singkong Pedas',
                'description' => 'Keripik singkong pedas kemasan 200 gram.',
                'normal_price' => 15000,
                'surplus_price' => 12000,
                'stock' => 15,
                'pickup_deadline' => now()->addDays(2),
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                'merchant' => 'merchant2@replate.test',
                'category' => 'Buah & Sayur',
                'name' => 'Salad Buah Segar',
                'description' => 'Potongan buah segar dengan saus yogurt.',
                'normal_price' => 20000,
                'surplus_price' => 10000,
                'stock' => 4,
                'pickup_deadline' => now()->addHours(2),
                'status' => Product::STATUS_ACTIVE,
            ],
            [
                // Nonaktif: tidak boleh tampil di katalog.
                'merchant' => 'merchant2@replate.test',
                'category' => 'Makanan Berat',
                'name' => 'Soto Ayam Porsi',
                'description' => 'Soto ayam dengan nasi, kuah dipisah.',
                'normal_price' => 24000,
                'surplus_price' => 14000,
                'stock' => 5,
                'pickup_deadline' => now()->addDay(),
                'status' => Product::STATUS_INACTIVE,
            ],
        ];

        foreach ($items as $item) {
            // Lewat relasi: user_id ditetapkan dari merchant, tidak dari array.
            $merchants[$item['merchant']]->products()->updateOrCreate(
                ['name' => $item['name']],
                [
                    'category_id' => $categories[$item['category']],
                    'description' => $item['description'],
                    'normal_price' => $item['normal_price'],
                    'surplus_price' => $item['surplus_price'],
                    'stock' => $item['stock'],
                    'pickup_deadline' => $item['pickup_deadline'],
                    'status' => $item['status'],
                ],
            );
        }
    }
}