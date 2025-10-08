<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Tag;
use App\Models\Voucher;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Address;
use App\Models\Order;
use App\Models\PaymentTransaction;
use Database\Factories\CartItemFactory;
use Database\Factories\PaymentTransactionFactory;
use Database\Factories\ProductVariantFactory;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create roles and permissions
        $this->createRolesAndPermissions();

        // Create users
        $users = $this->createUsers();

        // Create categories
        $categories = $this->createCategories();

        // Create tags
        $tags = $this->createTags();

        // Create products with variants
        $products = $this->createProductsWithVariants($categories, $tags);

        // Create vouchers
        $vouchers = $this->createVouchers($categories, $products);

        // Create addresses for users
        $this->createAddresses($users);

        // Create carts and cart items
        $this->createCartsWithItems($users, $products);

        // Create orders with payment transactions
        $this->createOrdersWithPayments($users, $vouchers);
    }

    private function createRolesAndPermissions(): void
    {
        // Create permissions
        $permissions = [
            'view products',
            'create products',
            'edit products',
            'delete products',
            'view orders',
            'manage orders',
            'view users',
            'manage users',
            'view vouchers',
            'manage vouchers',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $customerRole = Role::firstOrCreate(['name' => 'customer']);

        // Assign permissions to roles
        $adminRole->syncPermissions($permissions);
        $customerRole->syncPermissions(['view products']);

        $this->command->info('✓ Roles and permissions created');
    }

    private function createUsers(): \Illuminate\Database\Eloquent\Collection
    {
        // Create admin user
        $admin = User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
        ]);
        $admin->assignRole('admin');

        // Create customer users
        $customers = User::factory(20)->create();
        foreach ($customers as $customer) {
            $customer->assignRole('customer');
        }

        $this->command->info('✓ Users created: 1 admin + 20 customers');

        return collect([$admin])->merge($customers);
    }

    private function createCategories(): \Illuminate\Database\Eloquent\Collection
    {
        // Create main categories
        $mainCategories = collect([
            'Fashion & Clothing',
            'Electronics',
            'Home & Garden',
            'Sports & Outdoor',
            'Books & Media',
        ])->map(fn($name) => Category::factory()->create([
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name),
        ]));

        // Create subcategories
        $subCategories = collect();
        foreach ($mainCategories as $parent) {
            $subs = Category::factory(3)->create([
                'parent_id' => $parent->id,
            ]);
            $subCategories = $subCategories->merge($subs);
        }

        $this->command->info('✓ Categories created: ' . $mainCategories->count() . ' main + ' . $subCategories->count() . ' sub');

        return $mainCategories->merge($subCategories);
    }

    private function createTags(): \Illuminate\Database\Eloquent\Collection
    {
        $tags = Tag::factory(15)->create();

        $this->command->info('✓ Tags created: ' . $tags->count());

        return $tags;
    }

    private function createProductsWithVariants($categories, $tags): \Illuminate\Database\Eloquent\Collection
    {
        $products = collect();

        foreach ($categories as $category) {
            $categoryProducts = Product::factory(rand(2, 8))->create([
                'category_id' => $category->id,
            ]);

            // Create variants for each product
            foreach ($categoryProducts as $product) {
                // Create 2-5 variants per product
                ProductVariantFactory::factory(rand(2, 5))->create([
                    'product_id' => $product->id,
                ]);

                // Attach random tags to products
                $product->tags()->attach($tags->random(rand(1, 4))->pluck('id'));

                // Update product stock total based on variants
                $product->update([
                    'stock_total' => $product->variants->sum('stock'),
                ]);
            }

            $products = $products->merge($categoryProducts);
        }

        $this->command->info('✓ Products created: ' . $products->count() . ' with variants');

        return $products;
    }

    private function createVouchers($categories, $products): \Illuminate\Database\Eloquent\Collection
    {
        // Create general vouchers
        $generalVouchers = Voucher::factory(10)->create();

        // Create category-specific vouchers
        $categoryVouchers = Voucher::factory(5)->create();
        foreach ($categoryVouchers as $voucher) {
            $voucher->categories()->attach($categories->random(rand(1, 3))->pluck('id'));
        }

        // Create product-specific vouchers
        $productVouchers = Voucher::factory(3)->create();
        foreach ($productVouchers as $voucher) {
            $voucher->products()->attach($products->random(rand(1, 5))->pluck('id'));
        }

        $allVouchers = $generalVouchers->merge($categoryVouchers)->merge($productVouchers);

        $this->command->info('✓ Vouchers created: ' . $allVouchers->count());

        return $allVouchers;
    }

    private function createAddresses($users): void
    {
        foreach ($users as $user) {
            // Create 1-3 addresses per user
            $addresses = Address::factory(rand(1, 3))->create([
                'user_id' => $user->id,
            ]);

            // Set first address as default
            $addresses->first()->update(['is_default' => true]);
        }

        $this->command->info('✓ Addresses created for all users');
    }

    private function createCartsWithItems($users, $products): void
    {
        $cartCount = 0;
        $itemCount = 0;

        // Create carts for some users (not all)
        foreach ($users->random(15) as $user) {
            $cart = Cart::factory()->create([
                'user_id' => $user->id,
            ]);

            // Add 1-5 items to cart
            $itemsToAdd = rand(1, 5);
            for ($i = 0; $i < $itemsToAdd; $i++) {
                $randomProduct = $products->random();
                if ($randomProduct->variants->count() > 0) {
                    $randomVariant = $randomProduct->variants->random();
                    CartItemFactory::factory()->create([
                        'cart_id' => $cart->id,
                        'product_variant_id' => $randomVariant->id,
                    ]);
                    $itemCount++;
                }
            }
            $cartCount++;
        }

        // Create some guest carts
        for ($i = 0; $i < 5; $i++) {
            $cart = Cart::factory()->guest()->create();

            // Add items to guest cart
            $itemsToAdd = rand(1, 3);
            for ($j = 0; $j < $itemsToAdd; $j++) {
                $randomProduct = $products->random();
                if ($randomProduct->variants->count() > 0) {
                    $randomVariant = $randomProduct->variants->random();
                    CartItemFactory::factory()->create([
                        'cart_id' => $cart->id,
                        'product_variant_id' => $randomVariant->id,
                    ]);
                    $itemCount++;
                }
            }
            $cartCount++;
        }

        $this->command->info("✓ Carts created: $cartCount carts with $itemCount items");
    }

    private function createOrdersWithPayments($users, $vouchers): void
    {
        $orderCount = 0;
        $paymentCount = 0;

        // Create orders for users
        foreach ($users->random(15) as $user) {
            $ordersToCreate = rand(1, 3);

            for ($i = 0; $i < $ordersToCreate; $i++) {
                $hasVoucher = fake()->boolean(30); // 30% chance

                $order = Order::factory()->create([
                    'user_id' => $user->id,
                    'voucher_id' => $hasVoucher && $vouchers->count() > 0 ? $vouchers->random()->id : null,
                    'shipping_address' => $user->addresses()->where('is_default', true)->first()?->address ?? fake()->address(),
                ]);

                // Create payment transaction for each order
                $payment = PaymentTransactionFactory::factory()->create([
                    'order_id' => $order->id,
                    'amount' => $order->total,
                ]);

                $orderCount++;
                $paymentCount++;
            }
        }

        $this->command->info("✓ Orders created: $orderCount orders with $paymentCount payments");
    }
}


/**/
/* namespace Database\Seeders; */
/**/
/* use App\Models\User; */
/* // use Illuminate\Database\Console\Seeds\WithoutModelEvents; */
/* use Illuminate\Database\Seeder; */
/**/
/* class DatabaseSeeder extends Seeder */
/* { */
/*     /** */
/*      * Seed the application's database. */
/*      */
/*     public function run(): void */
/*     { */
/*         // User::factory(10)->create(); */
/**/
/*         User::factory()->create([ */
/*             'name' => 'Test User', */
/*             'email' => 'test@example.com', */
/*         ]); */
/*     } */
/* } */
