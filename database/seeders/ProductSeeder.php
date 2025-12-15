<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $products = [
            [
                'category' => 'Electronics',
                'name' => 'Wireless Headphones',
                'description' => 'Premium wireless headphones with noise cancellation',
                'price' => 500000,
                'discount_price' => 450000,
                'stock' => 50,
            ],
            [
                'category' => 'Electronics',
                'name' => 'Smart Watch',
                'description' => 'Fitness tracking smartwatch with heart rate monitor',
                'price' => 750000,
                'stock' => 30,
            ],
            [
                'category' => 'Fashion',
                'name' => 'Casual T-Shirt',
                'description' => 'Comfortable cotton t-shirt for everyday wear',
                'price' => 150000,
                'discount_price' => 120000,
                'stock' => 100,
            ],
            [
                'category' => 'Fashion',
                'name' => 'Denim Jeans',
                'description' => 'Classic blue denim jeans',
                'price' => 350000,
                'stock' => 75,
            ],
            [
                'category' => 'Home & Living',
                'name' => 'Table Lamp',
                'description' => 'Modern LED table lamp with adjustable brightness',
                'price' => 200000,
                'stock' => 40,
            ],
            [
                'category' => 'Home & Living',
                'name' => 'Throw Pillow',
                'description' => 'Soft decorative throw pillow',
                'price' => 100000,
                'discount_price' => 80000,
                'stock' => 120,
            ],
            [
                'category' => 'Sports',
                'name' => 'Yoga Mat',
                'description' => 'Non-slip yoga mat for workout',
                'price' => 180000,
                'stock' => 60,
            ],
            [
                'category' => 'Sports',
                'name' => 'Running Shoes',
                'description' => 'Lightweight running shoes for athletes',
                'price' => 550000,
                'discount_price' => 495000,
                'stock' => 45,
            ],
            [
                'category' => 'Books',
                'name' => 'Programming Guide',
                'description' => 'Complete guide to modern programming',
                'price' => 250000,
                'stock' => 30,
            ],
            [
                'category' => 'Books',
                'name' => 'Notebook Set',
                'description' => 'Set of 3 premium notebooks',
                'price' => 90000,
                'stock' => 150,
            ],
            [
                'category' => 'Beauty',
                'name' => 'Facial Cleanser',
                'description' => 'Gentle facial cleanser for all skin types',
                'price' => 120000,
                'discount_price' => 100000,
                'stock' => 80,
            ],
            [
                'category' => 'Beauty',
                'name' => 'Moisturizer',
                'description' => 'Hydrating moisturizer with SPF',
                'price' => 180000,
                'stock' => 70,
            ],
        ];

        foreach ($products as $productData) {
            $category = Category::where('name', $productData['category'])->first();
            
            $product = Product::create([
                'category_id' => $category->id,
                'name' => $productData['name'],
                'slug' => Str::slug($productData['name']),
                'description' => $productData['description'],
                'price' => $productData['price'],
                'discount_price' => $productData['discount_price'] ?? null,
                'stock' => $productData['stock'],
                'sku' => 'SKU-' . strtoupper(Str::random(8)),
                'is_active' => true,
            ]);

            // Create a placeholder image (you can replace with actual images later)
            ProductImage::create([
                'product_id' => $product->id,
                'image' => 'products/placeholder.jpg',
                'is_primary' => true,
            ]);
        }
    }
}