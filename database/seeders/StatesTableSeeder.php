<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class StatesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('states')->delete();
        
        \DB::table('states')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'آذربایجان شرقی',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'آذربایجان غربی',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'اردبیل',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'اصفهان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'البرز',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'ایلام',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'بوشهر',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'تهران',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            8 => 
            array (
                'id' => 9,
                'name' => 'چهارمحال و بختیاری',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            9 => 
            array (
                'id' => 10,
                'name' => 'خراسان جنوبی',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            10 => 
            array (
                'id' => 11,
                'name' => 'خراسان رضوی',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            11 => 
            array (
                'id' => 12,
                'name' => 'خراسان شمالی',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            12 => 
            array (
                'id' => 13,
                'name' => 'خوزستان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            13 => 
            array (
                'id' => 14,
                'name' => 'زنجان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            14 => 
            array (
                'id' => 15,
                'name' => 'سمنان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            15 => 
            array (
                'id' => 16,
                'name' => 'سیستان و بلوچستان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            16 => 
            array (
                'id' => 17,
                'name' => 'فارس',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            17 => 
            array (
                'id' => 18,
                'name' => 'قزوین',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            18 => 
            array (
                'id' => 19,
                'name' => 'قم',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            19 => 
            array (
                'id' => 20,
                'name' => 'کردستان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            20 => 
            array (
                'id' => 21,
                'name' => 'کرمان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            21 => 
            array (
                'id' => 22,
                'name' => 'کرمانشاه',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            22 => 
            array (
                'id' => 23,
                'name' => 'کهگیلویه و بویراحمد',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            23 => 
            array (
                'id' => 24,
                'name' => 'گلستان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            24 => 
            array (
                'id' => 25,
                'name' => 'گیلان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            25 => 
            array (
                'id' => 26,
                'name' => 'لرستان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            26 => 
            array (
                'id' => 27,
                'name' => 'مازندران',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            27 => 
            array (
                'id' => 28,
                'name' => 'مرکزی',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            28 => 
            array (
                'id' => 29,
                'name' => 'هرمزگان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            29 => 
            array (
                'id' => 30,
                'name' => 'همدان',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            30 => 
            array (
                'id' => 31,
                'name' => 'یزد',
                'country_id' => 15,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
        ));
        
        
    }
}