<?php

use App\Livewire\Admin\AdminList\Index as AdminListIndex;
use App\Livewire\Admin\Categories\FeaturesValues\Index as FeaturesValues;
use App\Livewire\Admin\Categories\Index as Categories;
use App\Livewire\Admin\City\Index as CityIndex;
use App\Livewire\Admin\Country\Index as Country;
use App\Livewire\Admin\Coupon\Index as CouponIndex;
use App\Livewire\Admin\Dashboard\Index as Dashboard;
use App\Livewire\Admin\Deliver\Index as Deliver;
use App\Livewire\Admin\Login\Index as Login;
use App\Livewire\Admin\Products\Content\Index as ProductsContent;
use App\Livewire\Admin\Products\Content\Upload\Index as ProductsUpload;
use App\Livewire\Admin\Products\Create\Index as ProductsCreate;
use App\Livewire\Admin\Products\Edit\Index as ProductsEdit;
use App\Livewire\Admin\Products\Feature\Index as ProductsFeature;
use App\Livewire\Admin\Products\Show\Index as ProductsShow;
use App\Livewire\Admin\SliderCcontainer\Index as SliderCcontainer;
use App\Livewire\Admin\State\Index as State;
use App\Livewire\Admin\Categories\Features\Index as FeatureIndex;
use App\Livewire\Admin\Story\Index as StoryIndex;
use App\Livewire\Admin\UserList\Index as UserListIndex;
Route::get('/login', Login::class)->name('LoginAdmin');
Route::middleware(['admin'])->group(function () {

    Route::get('/', Dashboard::class)
        ->name('dashboard');

    Route::get('/country', Country::class)

        ->name('country');

    Route::get('/state', State::class)

        ->name('state');

    Route::get('/city', CityIndex::class)

        ->name('city');

    Route::get('/categories', Categories::class)

        ->name('categories');

    Route::get('/{category}/features', FeatureIndex::class)

        ->name('features.index');

    Route::get('/categories/{category}/features/{feature}/FeaturesValues', FeaturesValues::class)

        ->name('features.values');

    Route::get('/products', ProductsShow::class)

        ->name('ProductsShow');

    Route::get('/products/create', ProductsCreate::class)

        ->name('ProductsCreate');

    Route::get('/products/{p_code}/edit', ProductsEdit::class)
        ->name('products.edit');

    Route::get('/products/feature/{p_code}', ProductsFeature::class)

        ->name('ProductsFeature');

    Route::get('/products/{p_code}/content', ProductsContent::class)

        ->name('ProductsContent');

    Route::post('/products/{p_code}/content/upload', ProductsUpload::class)

        ->name('ProductsUpload');

    Route::get('/delivery', Deliver::class)

        ->name('deliver');

    Route::get('/story', StoryIndex::class)

        ->name('StoryIndex');

    Route::get('/slider', SliderCcontainer::class)

        ->name('SliderCcontainer');

    Route::get('/coupon', CouponIndex::class)

        ->name('CouponIndex');

    Route::get('/user', UserListIndex::class)

        ->name('UserListIndex');

    Route::get('/personnel', AdminListIndex::class)

        ->name('AdminListIndex');

});
