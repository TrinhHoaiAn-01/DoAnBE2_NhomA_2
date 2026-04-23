<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        foreach ([
            [
                'name' => 'Quan tri vien',
                'code' => 'admin',
                'description' => 'Toan quyen trong khu vuc quan tri',
                'permission_scope' => ['admin' => ['view', 'edit', 'approve']],
            ],
            [
                'name' => 'Khach hang',
                'code' => 'customer',
                'description' => 'Tai khoan mua hang tren giao dien khach',
                'permission_scope' => ['storefront' => ['view', 'buy']],
            ],
        ] as $role) {
            Role::query()->updateOrCreate(
                ['code' => $role['code']],
                $role + ['is_active' => true]
            );
        }

        User::query()->updateOrCreate(
            ['email' => 'trinhhoaia03@gmail.com'],
            [
                'name' => 'Trịnh Hoài An',
                'role_id' => Role::query()->where('code', 'admin')->value('id'),
                'phone' => '0912345678',
                'status' => 'active',
                'password' => 'password',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'role_id' => Role::query()->where('code', 'customer')->value('id'),
                'phone' => '0912345678',
                'status' => 'active',
                'password' => 'password',
            ]
        );

        foreach ([
            ['name' => 'Nguyen Minh Anh', 'email' => 'minhanh@example.com', 'phone' => '0912345679'],
            ['name' => 'Tran Quoc Bao', 'email' => 'quocbao@example.com', 'phone' => '0908222333'],
            ['name' => 'Le Thu Ha', 'email' => 'thuha@example.com', 'phone' => '0933456789'],
        ] as $demoUser) {
            User::query()->updateOrCreate(
                ['email' => $demoUser['email']],
                $demoUser + [
                    'role_id' => Role::query()->where('code', 'customer')->value('id'),
                    'status' => 'active',
                    'password' => 'password',
                ]
            );
        }

        foreach ([
            ['name' => 'Thuc pham', 'icon' => 'fa-apple-whole', 'sort_order' => 1],
            ['name' => 'Do uong', 'icon' => 'fa-bottle-water', 'sort_order' => 2],
            ['name' => 'My pham', 'icon' => 'fa-spray-can-sparkles', 'sort_order' => 3],
            ['name' => 'Gia dung', 'icon' => 'fa-blender', 'sort_order' => 4],
        ] as $category) {
            Category::query()->updateOrCreate(
                ['slug' => \Illuminate\Support\Str::slug($category['name'])],
                $category + ['is_active' => true]
            );
        }

        $products = [
            ['category' => 'Do uong', 'name' => 'Sua tuoi Neo 1L', 'sku' => 'NM-SUA-001', 'brand' => 'NeoFresh', 'price' => 49000, 'original_price' => 59000, 'stock' => 42],
            ['category' => 'Thuc pham', 'name' => 'Gao thom 5kg', 'sku' => 'NM-GAO-005', 'brand' => 'An Lanh', 'price' => 129000, 'original_price' => 145000, 'stock' => 18],
            ['category' => 'Gia dung', 'name' => 'Nuoc rua chen', 'sku' => 'NM-CHEN-003', 'brand' => 'CleanMax', 'price' => 39000, 'original_price' => 45000, 'stock' => 7],
            ['category' => 'My pham', 'name' => 'Dau goi thao moc', 'sku' => 'NM-GOI-002', 'brand' => 'LeafCare', 'price' => 79000, 'original_price' => 99000, 'stock' => 0],
            ['category' => 'Do uong', 'name' => 'Ca phe hoa tan', 'sku' => 'NM-CAPHE-004', 'brand' => 'Morning', 'price' => 69000, 'original_price' => 79000, 'stock' => 25],
            ['category' => 'Thuc pham', 'name' => 'Banh quy bo', 'sku' => 'NM-BANH-006', 'brand' => 'BakeHouse', 'price' => 54000, 'original_price' => 64000, 'stock' => 33],
        ];

        foreach ($products as $item) {
            $category = Category::query()->where('name', $item['category'])->first();

            if (! $category) {
                continue;
            }

            Product::query()->updateOrCreate(
                ['sku' => $item['sku']],
                [
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'slug' => \Illuminate\Support\Str::slug($item['name']),
                    'brand' => $item['brand'],
                    'description' => 'San pham demo cho tien do phat trien NeoMart.',
                    'price' => $item['price'],
                    'original_price' => $item['original_price'],
                    'stock' => $item['stock'],
                    'image_url' => 'https://placehold.co/600x400?text='.urlencode($item['name']),
                    'is_active' => true,
                ]
            );
        }

        $user = User::query()->where('email', 'test@example.com')->first();
        $product = Product::query()->first();

        if ($user && $product) {
            $order = Order::query()->updateOrCreate(
                ['order_number' => 'NM260423001'],
                [
                    'user_id' => $user->id,
                    'recipient_name' => $user->name,
                    'phone' => $user->phone ?? '0912345678',
                    'address' => '12 Nguyen Van Bao, Go Vap',
                    'payment_method' => 'cod',
                    'status' => 'pending',
                    'subtotal' => $product->price,
                    'shipping_fee' => 18000,
                    'total' => $product->price + 18000,
                ]
            );

            OrderItem::query()->updateOrCreate(
                ['order_id' => $order->id, 'product_id' => $product->id],
                [
                    'product_name' => $product->name,
                    'sku' => $product->sku,
                    'quantity' => 1,
                    'unit_price' => $product->price,
                    'line_total' => $product->price,
                ]
            );
        }

        $secondUser = User::query()->where('email', 'minhanh@example.com')->first();
        $secondProduct = Product::query()->skip(1)->first();

        if ($secondUser && $secondProduct) {
            $order = Order::query()->updateOrCreate(
                ['order_number' => 'NM260423002'],
                [
                    'user_id' => $secondUser->id,
                    'recipient_name' => $secondUser->name,
                    'phone' => $secondUser->phone ?? '0912345679',
                    'address' => '45 Le Van Viet, Thu Duc',
                    'payment_method' => 'bank',
                    'status' => 'processing',
                    'subtotal' => $secondProduct->price * 2,
                    'shipping_fee' => 18000,
                    'total' => ($secondProduct->price * 2) + 18000,
                ]
            );

            OrderItem::query()->updateOrCreate(
                ['order_id' => $order->id, 'product_id' => $secondProduct->id],
                [
                    'product_name' => $secondProduct->name,
                    'sku' => $secondProduct->sku,
                    'quantity' => 2,
                    'unit_price' => $secondProduct->price,
                    'line_total' => $secondProduct->price * 2,
                ]
            );
        }

        $admin = User::query()->where('email', 'trinhhoaia03@gmail.com')->first();

        if ($admin) {
            ActivityLog::query()->updateOrCreate(
                ['action' => 'seed_admin_login', 'target_type' => 'user', 'target_id' => $admin->id],
                [
                    'user_id' => $admin->id,
                    'description' => 'Tao du lieu log mau cho admin',
                ]
            );

            ActivityLog::query()->updateOrCreate(
                ['action' => 'seed_order_review', 'target_type' => 'order', 'target_id' => Order::query()->where('order_number', 'NM260423002')->value('id')],
                [
                    'user_id' => $admin->id,
                    'description' => 'Xem va kiem tra don hang demo dang xu ly',
                ]
            );
        }
    }
}
