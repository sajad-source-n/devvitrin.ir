<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('products')->delete();
        
        \DB::table('products')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'آیفون ۱۷',
                'short_title' => 'گوشی اپل آیفون ۱۷',
                'price' => 310000000,
                'discount' => 10,
                'short_description' => NULL,
                'long_description' => NULL,
                'stock' => 12000,
                'featured' => 1,
                'discount_duration' => '2025-10-16',
                'seller_id' => NULL,
                'category_id' => 1,
                'p_code' => 'PRJ-288847',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:53:12',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'لپتاپ گیمینگ ردراگون ۱۸',
                'short_title' => 'لپتاپ گیمینگ ردراگون ۱۸ – قدرت، سرعت و طراحی حرفه‌ای برای گیمرها',
                'price' => 450000000,
                'discount' => 10,
                'short_description' => NULL,
                'long_description' => NULL,
                'stock' => 1400,
                'featured' => 1,
                'discount_duration' => '2025-10-30',
                'seller_id' => NULL,
                'category_id' => 2,
                'p_code' => 'PRJ-884069',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:25',
                'updated_at' => '2025-10-06 18:52:25',
            ),
        ));
        
        
    }
}