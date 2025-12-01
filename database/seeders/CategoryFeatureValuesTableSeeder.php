<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CategoryFeatureValuesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('category_feature_values')->delete();
        
        \DB::table('category_feature_values')->insert(array (
            0 => 
            array (
                'id' => 12,
                'category_feature_id' => 12,
                'value' => 'AMOLED',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:16:56',
                'updated_at' => '2025-10-06 18:16:56',
            ),
            1 => 
            array (
                'id' => 13,
                'category_feature_id' => 12,
                'value' => 'Super AMOLED',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:17:11',
                'updated_at' => '2025-10-06 18:17:11',
            ),
            2 => 
            array (
                'id' => 14,
                'category_feature_id' => 12,
                'value' => 'OLED',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:17:19',
                'updated_at' => '2025-10-06 18:17:19',
            ),
            3 => 
            array (
                'id' => 15,
                'category_feature_id' => 12,
                'value' => 'Dynamic AMOLED 2X',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:17:31',
                'updated_at' => '2025-10-06 18:17:31',
            ),
            4 => 
            array (
                'id' => 16,
                'category_feature_id' => 11,
                'value' => 'دفترچه راهنما',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:18:09',
                'updated_at' => '2025-10-06 18:18:09',
            ),
            5 => 
            array (
                'id' => 17,
                'category_feature_id' => 11,
                'value' => 'شارژر دیواری',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:18:17',
                'updated_at' => '2025-10-06 18:18:17',
            ),
            6 => 
            array (
                'id' => 18,
                'category_feature_id' => 11,
                'value' => 'کابل شارژ',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:18:42',
                'updated_at' => '2025-10-06 18:18:42',
            ),
            7 => 
            array (
                'id' => 19,
                'category_feature_id' => 9,
                'value' => 'HD',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:19:43',
                'updated_at' => '2025-10-06 18:19:43',
            ),
            8 => 
            array (
                'id' => 20,
                'category_feature_id' => 9,
                'value' => 'HD+',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:19:52',
                'updated_at' => '2025-10-06 18:19:52',
            ),
            9 => 
            array (
                'id' => 21,
                'category_feature_id' => 9,
                'value' => 'Full HD',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:19:59',
                'updated_at' => '2025-10-06 18:19:59',
            ),
            10 => 
            array (
                'id' => 22,
                'category_feature_id' => 9,
                'value' => 'Full HD+',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:20:09',
                'updated_at' => '2025-10-06 18:20:09',
            ),
            11 => 
            array (
                'id' => 23,
                'category_feature_id' => 8,
                'value' => 'HDMI',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:20:52',
                'updated_at' => '2025-10-06 18:20:52',
            ),
            12 => 
            array (
                'id' => 24,
                'category_feature_id' => 8,
                'value' => 'NFC',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:20:58',
                'updated_at' => '2025-10-06 18:20:58',
            ),
            13 => 
            array (
                'id' => 25,
                'category_feature_id' => 8,
                'value' => 'Wi-Fi 6E',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:21:11',
                'updated_at' => '2025-10-06 18:21:11',
            ),
            14 => 
            array (
                'id' => 26,
                'category_feature_id' => 6,
                'value' => 'Android 11',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:21:44',
                'updated_at' => '2025-10-06 18:21:44',
            ),
            15 => 
            array (
                'id' => 27,
                'category_feature_id' => 6,
                'value' => 'Android 12',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:21:53',
                'updated_at' => '2025-10-06 18:21:53',
            ),
            16 => 
            array (
                'id' => 28,
                'category_feature_id' => 6,
                'value' => 'Android 13',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:22:07',
                'updated_at' => '2025-10-06 18:22:07',
            ),
            17 => 
            array (
                'id' => 29,
                'category_feature_id' => 5,
                'value' => 'تک سیم‌کارت',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:22:35',
                'updated_at' => '2025-10-06 18:22:35',
            ),
            18 => 
            array (
                'id' => 30,
                'category_feature_id' => 5,
                'value' => 'دو سیم‌کارت',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:22:42',
                'updated_at' => '2025-10-06 18:22:42',
            ),
            19 => 
            array (
                'id' => 31,
                'category_feature_id' => 5,
                'value' => 'سه سیم‌کارت',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:22:52',
                'updated_at' => '2025-10-06 18:22:52',
            ),
            20 => 
            array (
                'id' => 32,
                'category_feature_id' => 1,
                'value' => 'هوشمند',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:23:15',
                'updated_at' => '2025-10-06 18:23:15',
            ),
            21 => 
            array (
                'id' => 33,
                'category_feature_id' => 1,
                'value' => 'تاشو',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:23:22',
                'updated_at' => '2025-10-06 18:23:22',
            ),
            22 => 
            array (
                'id' => 34,
                'category_feature_id' => 1,
                'value' => 'گیمینگ',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:23:28',
                'updated_at' => '2025-10-06 18:23:28',
            ),
            23 => 
            array (
                'id' => 35,
                'category_feature_id' => 1,
                'value' => 'پرچم‌دار',
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:23:38',
                'updated_at' => '2025-10-06 18:23:38',
            ),
        ));
        
        
    }
}