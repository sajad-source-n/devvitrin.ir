<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'country_id'];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    // متد ایجاد یا ویرایش
    public function submit($name, $countryId, $id = null)
    {
        if ($id) {
            $state = self::find($id);
            $state->update([
                'name' => $name,
                'country_id' => $countryId,
            ]);
        } else {
            self::create([
                'name' => $name,
                'country_id' => $countryId,
            ]);
        }
    }
}
