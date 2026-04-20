<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->seedUsers();
            $categories = $this->seedCategories();
            $this->seedProducts($categories);
            $this->seedOrders();
        });
    }

    private function seedUsers(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Quản trị viên',
                'password' => Hash::make('123456'),
                'role' => 'admin',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'khach@gmail.com'],
            [
                'name' => 'Nguyễn Minh Khách',
                'password' => Hash::make('123456'),
                'role' => 'user',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'demo@silent.atelier'],
            [
                'name' => 'Trần Thị Demo',
                'password' => Hash::make('123456'),
                'role' => 'user',
            ]
        );
    }

    /**
     * @return array<string, Category>
     */
    private function seedCategories(): array
    {
        $names = ['Nam', 'Nữ', 'Phụ kiện', 'Giày dép'];
        $map = [];
        foreach ($names as $name) {
            $map[$name] = Category::query()->firstOrCreate(['name' => $name]);
        }

        return $map;
    }

    /**
     * @param  array<string, Category>  $categories
     */
    private function seedProducts(array $categories): void
    {
        $men = $categories['Nam'];
        $women = $categories['Nữ'];
        $acc = $categories['Phụ kiện'];
        $shoes = $categories['Giày dép'];

        $items = [
            [$women, 'Váy lụa tối Silent', 'Silhouette tối giản, chất liệu lụa satin.', 2890000, [
                ['size' => 'S', 'color' => 'Đen', 'stock' => 12],
                ['size' => 'M', 'color' => 'Đen', 'stock' => 8],
                ['size' => 'M', 'color' => 'Champagne', 'stock' => 5],
            ]],
            [$women, 'Áo khoác dạ dài', 'Cài nút ẩn, túi chéo.', 4250000, [
                ['size' => 'S', 'color' => 'Than', 'stock' => 4],
                ['size' => 'M', 'color' => 'Than', 'stock' => 6],
            ]],
            [$women, 'Áo len cổ lọ', 'Len mịn, giữ form.', 990000, [
                ['size' => 'S', 'color' => 'Trắng ngà', 'stock' => 10],
                ['size' => 'M', 'color' => 'Trắng ngà', 'stock' => 10],
                ['size' => 'M', 'color' => 'Đen', 'stock' => 14],
            ]],
            [$women, 'Chân váy pencil', 'Dáng ôm vừa, khóa sau.', 1750000, [
                ['size' => 'S', 'color' => 'Nâu đất', 'stock' => 7],
                ['size' => 'M', 'color' => 'Nâu đất', 'stock' => 9],
            ]],
            [$men, 'Áo sơ mi poplin đen', 'Cổ đứng, đường may sạch.', 1590000, [
                ['size' => 'M', 'color' => 'Đen', 'stock' => 20],
                ['size' => 'L', 'color' => 'Đen', 'stock' => 15],
                ['size' => 'L', 'color' => 'Trắng', 'stock' => 12],
            ]],
            [$men, 'Blazer không cấu trúc', 'Form mềm, phối được nhiều layer.', 3490000, [
                ['size' => 'S', 'color' => 'Than', 'stock' => 6],
                ['size' => 'M', 'color' => 'Than', 'stock' => 7],
                ['size' => 'L', 'color' => 'Than', 'stock' => 5],
            ]],
            [$men, 'Quần tây ống suông', 'Vải wool blend, xếp ly nhẹ.', 2190000, [
                ['size' => '30', 'color' => 'Đen', 'stock' => 8],
                ['size' => '32', 'color' => 'Đen', 'stock' => 10],
                ['size' => '32', 'color' => 'Xám chì', 'stock' => 6],
            ]],
            [$men, 'Áo phông premium cotton', 'Bo cổ dày, form relaxed.', 890000, [
                ['size' => 'M', 'color' => 'Trắng', 'stock' => 25],
                ['size' => 'L', 'color' => 'Trắng', 'stock' => 22],
                ['size' => 'L', 'color' => 'Đen', 'stock' => 18],
            ]],
            [$acc, 'Khăn lụa vuông', 'In họa tiết trừu tượng.', 450000, [
                ['size' => 'One size', 'color' => 'Vàng đồng', 'stock' => 30],
            ]],
            [$acc, 'Thắt lưng da grain', 'Khóa kim loại mờ.', 1250000, [
                ['size' => '90cm', 'color' => 'Nâu', 'stock' => 11],
                ['size' => '100cm', 'color' => 'Nâu', 'stock' => 9],
            ]],
            [$acc, 'Túi canvas mini', 'Quai da, khóa nam châm.', 890000, [
                ['size' => 'One size', 'color' => 'Kem', 'stock' => 15],
            ]],
            [$shoes, 'Giày loafer da lộn', 'Đế cao su, đệm mềm.', 2650000, [
                ['size' => '39', 'color' => 'Đen', 'stock' => 5],
                ['size' => '40', 'color' => 'Đen', 'stock' => 6],
                ['size' => '41', 'color' => 'Nâu', 'stock' => 4],
            ]],
            [$shoes, 'Sneaker da trắng', 'Đế chunky tối giản.', 3200000, [
                ['size' => '40', 'color' => 'Trắng', 'stock' => 8],
                ['size' => '41', 'color' => 'Trắng', 'stock' => 7],
            ]],
        ];

        foreach ($items as [$category, $name, $desc, $price, $variants]) {
            $product = Product::query()->create([
                'name' => $name,
                'description' => $desc,
                'price' => $price,
                'category_id' => $category->id,
                'image' => null,
            ]);
            foreach ($variants as $v) {
                ProductVariant::query()->create([
                    'product_id' => $product->id,
                    'size' => $v['size'],
                    'color' => $v['color'],
                    'stock' => $v['stock'],
                ]);
            }
        }
    }

    private function seedOrders(): void
    {
        $user = User::query()->where('email', 'khach@gmail.com')->first();
        if (! $user) {
            return;
        }

        $pickVariant = function (string $productName, ?string $size = null, ?string $color = null): ?ProductVariant {
            $product = Product::query()->where('name', $productName)->first();
            if (! $product) {
                return null;
            }

            return $product->variants()
                ->when($size !== null, fn ($q) => $q->where('size', $size))
                ->when($color !== null, fn ($q) => $q->where('color', $color))
                ->first();
        };

        $ordersData = [
            [
                'status' => Order::STATUS_PENDING,
                'name' => 'Nguyễn Minh Khách',
                'phone' => '0903123456',
                'address' => "12 Đường Lê Lợi, Q.1\nTP. Hồ Chí Minh",
                'lines' => [
                    ['product' => 'Áo sơ mi poplin đen', 'size' => 'M', 'color' => 'Đen', 'qty' => 1],
                    ['product' => 'Khăn lụa vuông', 'size' => 'One size', 'color' => 'Vàng đồng', 'qty' => 2],
                ],
            ],
            [
                'status' => Order::STATUS_SHIPPING,
                'name' => 'Nguyễn Minh Khách',
                'phone' => '0903123456',
                'address' => "45 Nguyễn Huệ, Q.1\nTP. Hồ Chí Minh",
                'lines' => [
                    ['product' => 'Váy lụa tối Silent', 'size' => 'S', 'color' => 'Đen', 'qty' => 1],
                ],
            ],
            [
                'status' => Order::STATUS_COMPLETED,
                'name' => 'Nguyễn Minh Khách',
                'phone' => '0903987654',
                'address' => "88 Trần Hưng Đạo, Q.5\nTP. Hồ Chí Minh",
                'lines' => [
                    ['product' => 'Blazer không cấu trúc', 'size' => 'M', 'color' => 'Than', 'qty' => 1],
                    ['product' => 'Quần tây ống suông', 'size' => '32', 'color' => 'Đen', 'qty' => 1],
                ],
            ],
            [
                'status' => Order::STATUS_CANCELLED,
                'name' => 'Nguyễn Minh Khách',
                'phone' => '0903555666',
                'address' => "1 Pasteur, Q.1\nTP. Hồ Chí Minh",
                'lines' => [
                    ['product' => 'Áo phông premium cotton', 'size' => 'M', 'color' => 'Trắng', 'qty' => 3],
                ],
            ],
        ];

        foreach ($ordersData as $row) {
            $total = 0;
            $resolved = [];

            foreach ($row['lines'] as $line) {
                $v = $pickVariant($line['product'], $line['size'], $line['color']);
                if (! $v) {
                    continue;
                }
                $unit = (float) $v->product->price;
                $qty = (int) $line['qty'];
                $total += $unit * $qty;
                $resolved[] = ['variant' => $v, 'qty' => $qty, 'unit' => $unit];
            }

            if ($resolved === []) {
                continue;
            }

            $order = Order::query()->create([
                'user_id' => $user->id,
                'name' => $row['name'],
                'phone' => $row['phone'],
                'address' => $row['address'],
                'total' => $total,
                'status' => $row['status'],
            ]);

            foreach ($resolved as $r) {
                OrderItem::query()->create([
                    'order_id' => $order->id,
                    'product_id' => $r['variant']->product_id,
                    'variant_id' => $r['variant']->id,
                    'quantity' => $r['qty'],
                    'price' => $r['unit'],
                ]);
            }
        }
    }
}
