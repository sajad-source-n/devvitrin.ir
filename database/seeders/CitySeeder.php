<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cities = [
            'کرج',
            'اشتهارد',
            'ساوجبلاغ',
            'طالقان',
            'نظرآباد',
            'هشتگرد',
        ];

        foreach ($cities as $city) {
            DB::table('cities')->insert([
                'name' => $city,
                'state_id' => 5, // آیدی استان البرز
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
