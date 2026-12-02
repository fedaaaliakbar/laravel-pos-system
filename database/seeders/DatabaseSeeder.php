<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\Product::create([
            'name' => 'لابتوب ديل احترافي',
            'barcode' => '1001',
            'price' => 350.00,
            'stock' => 12,
        ]);

        \App\Models\Product::create([
            'name' => 'شاشة ألعاب 27 بوصة',
            'barcode' => '1002',
            'price' => 120.00,
            'stock' => 3, // كمية أقل من 5 لتفعيل التنبيه الأحمر تلقائياً
        ]);

        \App\Models\Product::create([
            'name' => 'لوحة مفاتيح ميكانيكية',
            'barcode' => '1003',
            'price' => 45.00,
            'stock' => 20,
        ]);
    }

}
