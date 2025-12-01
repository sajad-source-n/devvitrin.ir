<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoryFeaturesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('category_features')->delete();
        
        \DB::table('category_features')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'نوع گوشی موبایل',
                'category_id' => 1,
                'deleted_at' => NULL,
                'created_at' => '2025-10-04 11:45:25',
                'updated_at' => '2025-10-04 11:45:25',
            ),
            1 => 
            array (
                'id' => 5,
                'name' => 'تعداد سیم کارت',
                'category_id' => 1,
                'deleted_at' => NULL,
                'created_at' => '2025-10-04 11:46:07',
                'updated_at' => '2025-10-04 11:46:07',
            ),
            2 => 
            array (
                'id' => 6,
                'name' => 'نسخه سیستم عامل',
                'category_id' => 1,
                'deleted_at' => NULL,
                'created_at' => '2025-10-04 11:47:35',
                'updated_at' => '2025-10-04 11:47:35',
            ),
            3 => 
            array (
                'id' => 8,
                'name' => 'درگاه‌ها و فناوری‌های ارتباطی',
                'category_id' => 2,
                'deleted_at' => NULL,
                'created_at' => '2025-10-04 11:56:16',
                'updated_at' => '2025-10-04 11:56:16',
            ),
            4 => 
            array (
                'id' => 9,
                'name' => 'رزولوشن صفحه نمایش',
                'category_id' => 2,
                'deleted_at' => NULL,
                'created_at' => '2025-10-04 11:56:33',
                'updated_at' => '2025-10-04 11:56:33',
            ),
            5 => 
            array (
                'id' => 11,
                'name' => 'اقلام همراه',
                'category_id' => 2,
                'deleted_at' => NULL,
                'created_at' => '2025-10-04 11:57:09',
                'updated_at' => '2025-10-04 11:57:09',
            ),
            6 => 
            array (
                'id' => 12,
                'name' => 'صفحه‌ نمایش',
                'category_id' => 2,
                'deleted_at' => NULL,
                'created_at' => '2025-10-05 17:47:42',
                'updated_at' => '2025-10-05 17:47:46',
            ),
        ));
        
        
    }
}