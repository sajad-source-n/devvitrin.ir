<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;

class Country extends Model
{
    use HasFactory;


    protected $guarded = [];

    public static function submit(string $name, ?int $countryId = null): Country
    {

        if (empty(trim($name))) {
            throw new \Exception('نام کشور نمی‌تواند خالی باشد');
        }

        try {

            $country = self::updateOrCreate(
                ['id' => $countryId],
                ['name' => $name]
            );

            return $country;

        } catch (\Exception $e) {

            Log::error('خطا در ثبت کشور: ' . $e->getMessage());


            throw new \Exception('ثبت کشور با خطا مواجه شد');
        }
    }
}
