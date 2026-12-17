<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'NTB')->firstOrFail();

        $cities = [
            '52.01' => 'Kabupaten Lombok Barat',
            '52.02' => 'Kabupaten Lombok Tengah',
            '52.71' => 'Kota Mataram',
            '52.72' => 'Kota Bima',
        ];

        foreach ($cities as $code => $name) {
            City::create(['province_id' => $province->id, 'code' => $code, 'name' => $name]);
        }
    }
}
