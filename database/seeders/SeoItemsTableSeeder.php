<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SeoItemsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('seo_items')->delete();
        
        \DB::table('seo_items')->insert(array (
            0 => 
            array (
                'id' => 1,
                'slug' => 'آیفون',
                'meta_title' => 'آیفون ۱۷ – مشخصات، قیمت و خرید گوشی iPhone 17 جدید اپل | فروشگاه رسمی',
                'meta_description' => 'گوشی اپل آیفون ۱۷ با تراشه قدرتمند A19، دوربین ۴۸ مگاپیکسلی، نمایشگر Super Retina XDR و طراحی مدرن معرفی شد. قیمت و مشخصات فنی آیفون ۱۷ را ببینید و همین حالا با گارانتی معتبر خرید کنید.',
                'type' => 'product',
                'ref_id' => 1,
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:49:14',
                'updated_at' => '2025-10-06 18:49:14',
            ),
            1 => 
            array (
                'id' => 2,
                'slug' => 'لپتاپ-گیمینگ-ردراگون',
                'meta_title' => 'لپتاپ گیمینگ ردراگون – مشخصات، قیمت و نقد و بررسی | فروشگاه رسمی',
                'meta_description' => 'لپتاپ گیمینگ ردراگون با پردازنده قدرتمند، کارت گرافیک اختصاصی، طراحی خنک‌کننده پیشرفته و نمایشگر با نرخ تازه‌سازی بالا، انتخابی ایده‌آل برای گیمرها و تولیدکنندگان محتواست.',
                'type' => 'product',
                'ref_id' => 2,
                'deleted_at' => NULL,
                'created_at' => '2025-10-06 18:52:26',
                'updated_at' => '2025-10-06 18:52:26',
            ),
        ));
        
        
    }
}