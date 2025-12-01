<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductImagesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('product_images')->delete();
        
        \DB::table('product_images')->insert(array (
            0 => 
            array (
                'id' => 1,
                'path' => 'products/1/large/آیفون-1.webp',
                'is_cover' => 1,
                'product_id' => 1,
                'size' => 'large',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:53:12',
            ),
            1 => 
            array (
                'id' => 2,
                'path' => 'products/1/medium/آیفون-1.webp',
                'is_cover' => 0,
                'product_id' => 1,
                'size' => 'medium',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:53:12',
            ),
            2 => 
            array (
                'id' => 3,
                'path' => 'products/1/small/آیفون-1.webp',
                'is_cover' => 0,
                'product_id' => 1,
                'size' => 'small',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:53:12',
            ),
            3 => 
            array (
                'id' => 4,
                'path' => 'products/1/large/آیفون-2.webp',
                'is_cover' => 0,
                'product_id' => 1,
                'size' => 'large',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:53:12',
            ),
            4 => 
            array (
                'id' => 5,
                'path' => 'products/1/medium/آیفون-2.webp',
                'is_cover' => 0,
                'product_id' => 1,
                'size' => 'medium',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:53:12',
            ),
            5 => 
            array (
                'id' => 6,
                'path' => 'products/1/small/آیفون-2.webp',
                'is_cover' => 0,
                'product_id' => 1,
                'size' => 'small',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:53:12',
            ),
            6 => 
            array (
                'id' => 7,
                'path' => 'products/1/large/آیفون-3.webp',
                'is_cover' => 0,
                'product_id' => 1,
                'size' => 'large',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:53:12',
            ),
            7 => 
            array (
                'id' => 8,
                'path' => 'products/1/medium/آیفون-3.webp',
                'is_cover' => 0,
                'product_id' => 1,
                'size' => 'medium',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:53:12',
            ),
            8 => 
            array (
                'id' => 9,
                'path' => 'products/1/small/آیفون-3.webp',
                'is_cover' => 0,
                'product_id' => 1,
                'size' => 'small',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:53:12',
            ),
            9 => 
            array (
                'id' => 10,
                'path' => 'products/2/large/لپتاپ-گیمینگ-ردراگون-1.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'large',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:25',
                'updated_at' => '2025-10-06 18:52:25',
            ),
            10 => 
            array (
                'id' => 11,
                'path' => 'products/2/medium/لپتاپ-گیمینگ-ردراگون-1.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'medium',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:25',
                'updated_at' => '2025-10-06 18:52:25',
            ),
            11 => 
            array (
                'id' => 12,
                'path' => 'products/2/small/لپتاپ-گیمینگ-ردراگون-1.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'small',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:25',
                'updated_at' => '2025-10-06 18:52:25',
            ),
            12 => 
            array (
                'id' => 13,
                'path' => 'products/2/large/لپتاپ-گیمینگ-ردراگون-2.webp',
                'is_cover' => 1,
                'product_id' => 2,
                'size' => 'large',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:25',
                'updated_at' => '2025-10-06 18:52:25',
            ),
            13 => 
            array (
                'id' => 14,
                'path' => 'products/2/medium/لپتاپ-گیمینگ-ردراگون-2.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'medium',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:25',
                'updated_at' => '2025-10-06 18:52:25',
            ),
            14 => 
            array (
                'id' => 15,
                'path' => 'products/2/small/لپتاپ-گیمینگ-ردراگون-2.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'small',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:25',
                'updated_at' => '2025-10-06 18:52:25',
            ),
            15 => 
            array (
                'id' => 16,
                'path' => 'products/2/large/لپتاپ-گیمینگ-ردراگون-3.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'large',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:26',
                'updated_at' => '2025-10-06 18:52:26',
            ),
            16 => 
            array (
                'id' => 17,
                'path' => 'products/2/medium/لپتاپ-گیمینگ-ردراگون-3.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'medium',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:26',
                'updated_at' => '2025-10-06 18:52:26',
            ),
            17 => 
            array (
                'id' => 18,
                'path' => 'products/2/small/لپتاپ-گیمینگ-ردراگون-3.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'small',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:26',
                'updated_at' => '2025-10-06 18:52:26',
            ),
            18 => 
            array (
                'id' => 19,
                'path' => 'products/2/large/لپتاپ-گیمینگ-ردراگون-4.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'large',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:26',
                'updated_at' => '2025-10-06 18:52:26',
            ),
            19 => 
            array (
                'id' => 20,
                'path' => 'products/2/medium/لپتاپ-گیمینگ-ردراگون-4.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'medium',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:26',
                'updated_at' => '2025-10-06 18:52:26',
            ),
            20 => 
            array (
                'id' => 21,
                'path' => 'products/2/small/لپتاپ-گیمینگ-ردراگون-4.webp',
                'is_cover' => 0,
                'product_id' => 2,
                'size' => 'small',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:26',
                'updated_at' => '2025-10-06 18:52:26',
            ),
        ));
        
        
    }
}