<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['city_id', 'code', 'name'])]
class District extends Model
{
    use SoftDeletes;

    protected function casts(): array
    {
        return ['city_id' => 'integer'];
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
