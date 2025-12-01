<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoriesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('categories')->delete();
        
        \DB::table('categories')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'گوشی موبایل',
                'category_id' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-09-27 19:07:56',
                'updated_at' => '2025-09-27 19:07:56',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'کالای دیجیتال',
                'category_id' => NULL,
                'deleted_at' => NULL,
                'created_at' => '2025-09-27 19:08:27',
                'updated_at' => '2025-09-27 19:08:27',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Apple',
                'category_id' => 1,
                'deleted_at' => NULL,
                'created_at' => '2025-09-27 19:09:57',
                'updated_at' => '2025-09-27 19:09:57',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'Samsung',
                'category_id' => 1,
                'deleted_at' => NULL,
                'created_at' => '2025-09-27 19:10:10',
                'updated_at' => '2025-09-27 19:10:10',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'Xiaomi',
                'category_id' => 1,
                'deleted_at' => NULL,
                'created_at' => '2025-09-27 19:10:19',
                'updated_at' => '2025-09-27 19:10:19',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'لپ‌تاپ',
                'category_id' => 2,
                'deleted_at' => NULL,
                'created_at' => '2025-09-27 19:11:19',
                'updated_at' => '2025-09-27 19:11:19',
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'تبلت',
                'category_id' => 2,
                'deleted_at' => NULL,
                'created_at' => '2025-09-27 19:11:34',
                'updated_at' => '2025-09-27 19:11:34',
            ),
        ));
        
        
    }
}