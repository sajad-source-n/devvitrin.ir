<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CategoriesTableSeeder::class,
            CategoryFeaturesTableSeeder::class,
            CategoryFeatureValuesTableSeeder::class,
            ProductsTableSeeder::class,
            ProductImagesTableSeeder::class,
            SeoItemsTableSeeder::class,
            RolesAndPermissionsSeeder::class,
        ]);
    }
}
