<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CitiesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('cities')->delete();
        
        \DB::table('cities')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'کرج',
                'state_id' => 5,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'اشتهارد',
                'state_id' => 5,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'ساوجبلاغ',
                'state_id' => 5,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'طالقان',
                'state_id' => 5,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'نظرآباد',
                'state_id' => 5,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'هشتگرد',
                'state_id' => 5,
                'created_at' => '2025-10-06 18:13:32',
                'updated_at' => '2025-10-06 18:13:32',
            ),
        ));
        
        
    }
}