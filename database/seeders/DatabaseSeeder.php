<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Store;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default store
        $store = Store::create([
            'name' => 'Cabang Pusat - Jakarta',
            'address' => 'Jl. Sudirman No. 1, Jakarta Pusat',
            'phone' => '021-1234567',
            'online_mode' => true,
        ]);

        // Create users
        $owner = User::create([
            'name' => 'Rudi Salim',
            'email' => 'owner@quickpos.com',
            'password' => Hash::make('password'),
            'role' => 'owner',
            'store_id' => $store->id,
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Budi Santoso',
            'email' => 'kasir@quickpos.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
            'store_id' => $store->id,
            'is_active' => true,
        ]);

        // Create categories
        $makanan = Category::create(['name' => 'Makanan', 'slug' => 'makanan']);
        $minuman = Category::create(['name' => 'Minuman', 'slug' => 'minuman']);
        $snack   = Category::create(['name' => 'Snack', 'slug' => 'snack']);
        $lainnya = Category::create(['name' => 'Lainnya', 'slug' => 'lainnya']);

        // Create products
        $products = [
            ['name' => 'Kopi Susu Gula Aren', 'price' => 18000, 'cost' => 8000, 'stock' => 45, 'category_id' => $minuman->id],
            ['name' => 'Caramel Macchiato', 'price' => 25000, 'cost' => 10000, 'stock' => 12, 'category_id' => $minuman->id],
            ['name' => 'Croissant Butter', 'price' => 15000, 'cost' => 6000, 'stock' => 8, 'category_id' => $makanan->id],
            ['name' => 'Red Velvet Cake', 'price' => 22000, 'cost' => 9000, 'stock' => 5, 'category_id' => $snack->id],
            ['name' => 'Iced Lemon Tea', 'price' => 12000, 'cost' => 4000, 'stock' => 50, 'category_id' => $minuman->id],
            ['name' => 'Brownies Panggang', 'price' => 10000, 'cost' => 4000, 'stock' => 20, 'category_id' => $snack->id],
            ['name' => 'Nasi Goreng Spesial', 'price' => 25000, 'cost' => 10000, 'stock' => 15, 'category_id' => $makanan->id],
            ['name' => 'Mie Ayam Bakso', 'price' => 20000, 'cost' => 8000, 'stock' => 10, 'category_id' => $makanan->id],
        ];

        $productModels = [];
        foreach ($products as $p) {
            $productModels[] = Product::create($p + ['is_active' => true]);
        }

        // Seed 7 days of transactions for chart
        $days = 7;
        $transCode = 1001;
        for ($i = $days - 1; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $numTransactions = rand(3, 8);
            for ($t = 0; $t < $numTransactions; $t++) {
                $selectedProducts = array_rand($productModels, rand(1, 3));
                if (!is_array($selectedProducts)) $selectedProducts = [$selectedProducts];

                $items = [];
                $subtotal = 0;
                foreach ($selectedProducts as $idx) {
                    $prod = $productModels[$idx];
                    $qty = rand(1, 3);
                    $sub = $prod->price * $qty;
                    $subtotal += $sub;
                    $items[] = [
                        'product_id' => $prod->id,
                        'product_name' => $prod->name,
                        'price' => $prod->price,
                        'qty' => $qty,
                        'subtotal' => $sub,
                    ];
                }

                $methods = ['tunai', 'qris', 'transfer'];
                $transaction = Transaction::create([
                    'transaction_code' => 'TRX-' . $transCode++,
                    'user_id' => $owner->id,
                    'store_id' => $store->id,
                    'subtotal' => $subtotal,
                    'discount' => 0,
                    'total' => $subtotal,
                    'payment_method' => $methods[array_rand($methods)],
                    'amount_paid' => $subtotal,
                    'change_amount' => 0,
                    'status' => 'completed',
                    'created_at' => $date,
                    'updated_at' => $date,
                ]);

                foreach ($items as $item) {
                    TransactionItem::create(array_merge($item, ['transaction_id' => $transaction->id]));
                }
            }
        }

        // Settings
        Setting::set('store_name', 'Cabang Pusat - Jakarta');
        Setting::set('store_address', 'Jl. Sudirman No. 1, Jakarta Pusat');
        Setting::set('store_phone', '021-1234567');
        Setting::set('payment_qris', '1');
        Setting::set('payment_tunai', '1');
        Setting::set('payment_transfer', '1');
        Setting::set('payment_split', '1');
        Setting::set('pin_lock', '0');
        Setting::set('face_unlock', '0');
    }
}
