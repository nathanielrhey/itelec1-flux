<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Customer;
use App\Models\OrderItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $adminEmail = config('admin.email');
        $adminPassword = config('admin.password');

        if ($adminEmail && $adminPassword) {
            if (strlen($adminPassword) < 12) {
                throw new \InvalidArgumentException('ADMIN_PASSWORD must be at least 12 characters.');
            }

            User::updateOrCreate(
                ['email' => $adminEmail],
                [
                    'name' => config('admin.name'),
                    'password' => Hash::make($adminPassword),
                    'role' => 'Admin',
                ]
            );
        }

        $food = Category::create([
            'name' => 'Pet Food',
            'description' => 'Dry kibble, wet pouches, and daily nutrition for dogs and cats.',
        ]);

        $grooming = Category::create([
            'name' => 'Grooming & Hygiene',
            'description' => 'Shampoos, brushes, ear cleaners, and nail care supplies.',
        ]);

        $accessories = Category::create([
            'name' => 'Accessories & Toys',
            'description' => 'Collars, leashes, bowls, and interactive play toys.',
        ]);

        $items = [
            [$food->id, 'Adult Dog Dry Kibble 5kg', 'Balanced chicken and rice kibble for adult dogs.', 890.00, 25],
            [$food->id, 'Kitten Wet Pouch Box (12s)', 'Tender salmon gravy pouches for kittens.', 540.00, 30],
            [$food->id, 'Hairball Control Cat Food 2kg', 'Fiber-rich dry formula to reduce hairballs.', 620.00, 18],
            [$food->id, 'Freeze-Dried Chicken Treats 150g', 'Single-ingredient high-protein training treats.', 280.00, 40],
            [$grooming->id, 'Oatmeal Soothing Pet Shampoo', 'Gentle soap-free shampoo for sensitive skin.', 250.00, 22],
            [$grooming->id, 'Slicker Grooming Brush', 'Fine stainless-steel pins for detangling coats.', 310.00, 15],
            [$grooming->id, 'Pet Ear Cleansing Solution', 'Mild vet-style ear cleaner for weekly care.', 220.00, 20],
            [$grooming->id, 'Pet Nail Clipper with Guard', 'Safety-guard trimmers for small to medium pets.', 195.00, 16],
            [$accessories->id, 'Reflective Nylon Dog Collar', 'Adjustable everyday collar with quick-release buckle.', 180.00, 35],
            [$accessories->id, 'Heavy-Duty Braided Leash', '1.5m reinforced leash for daily walks.', 290.00, 24],
            [$accessories->id, 'Stainless Steel Non-Slip Bowl', 'Rubber-base feeding bowl that resists tipping.', 240.00, 28],
            [$accessories->id, 'Interactive Cat Feather Wand', 'Engaging wand toy for daily indoor exercise.', 160.00, 32],
        ];

        $createdProducts = [];
        foreach ($items as [$categoryId, $name, $description, $price, $stock]) {
            $createdProducts[] = Product::create([
                'category_id' => $categoryId,
                'name' => $name,
                'description' => $description,
                'price' => $price,
                'stock' => $stock,
            ]);
        }

        $angela = Customer::firstOrCreate(
            ['full_name' => 'Angela Santos'],
            ['phone' => '09171234567', 'email' => 'angela@example.com']
        );
        $marco = Customer::firstOrCreate(
            ['full_name' => 'Marco Reyes'],
            ['phone' => '09981234567', 'email' => 'marco@example.com']
        );

        $firstOrder = Order::create([
            'customer_id' => $angela->id,
            'product_id' => $createdProducts[0]->id,
            'customer_name' => 'Angela Santos',
            'quantity' => 2,
            'total_price' => 1780.00,
            'status' => 'Completed',
            'order_date' => now()->subDay(),
        ]);

        OrderItem::create([
            'order_id' => $firstOrder->id,
            'product_id' => $createdProducts[0]->id,
            'quantity' => 2,
            'unit_price' => $createdProducts[0]->price,
        ]);

        $secondOrder = Order::create([
            'customer_id' => $marco->id,
            'product_id' => $createdProducts[4]->id,
            'customer_name' => 'Marco Reyes',
            'quantity' => 1,
            'total_price' => 250.00,
            'status' => 'Pending',
            'order_date' => now(),
        ]);

        OrderItem::create([
            'order_id' => $secondOrder->id,
            'product_id' => $createdProducts[4]->id,
            'quantity' => 1,
            'unit_price' => $createdProducts[4]->price,
        ]);
    }
}