<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $districts = [
            '52.01' => ['52.01.01' => 'Gerung', '52.01.02' => 'Kediri'],
            '52.02' => ['52.02.01' => 'Praya', '52.02.02' => 'Jonggat'],
            '52.71' => ['52.71.01' => 'Ampenan', '52.71.02' => 'Mataram'],
            '52.72' => ['52.72.01' => 'Rasanae Barat', '52.72.02' => 'Rasanae Timur'],
        ];

        foreach ($districts as $cityCode => $items) {
            $city = City::where('code', $cityCode)->firstOrFail();

            foreach ($items as $code => $name) {
                District::create(['city_id' => $city->id, 'code' => $code, 'name' => $name]);
            }
        }
    }
}
