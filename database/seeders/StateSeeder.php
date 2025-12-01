<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; // برای DB
// use App\Models\Country;  // فقط اگر میخوای مدل Country رو مستقیم استفاده کنی

class StateSeeder extends Seeder
{
    public function run(): void
    {
        $states = [
            'آذربایجان شرقی',
            'آذربایجان غربی',
            'اردبیل',
            'اصفهان',
            'البرز',
            'ایلام',
            'بوشهر',
            'تهران',
            'چهارمحال و بختیاری',
            'خراسان جنوبی',
            'خراسان رضوی',
            'خراسان شمالی',
            'خوزستان',
            'زنجان',
            'سمنان',
            'سیستان و بلوچستان',
            'فارس',
            'قزوین',
            'قم',
            'کردستان',
            'کرمان',
            'کرمانشاه',
            'کهگیلویه و بویراحمد',
            'گلستان',
            'گیلان',
            'لرستان',
            'مازندران',
            'مرکزی',
            'هرمزگان',
            'همدان',
            'یزد',
        ];

        foreach ($states as $state) {
            DB::table('states')->insert([
                'name' => $state,
                'country_id' => 15, // ایران
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
