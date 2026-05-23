<?php

namespace Database\Factories;

use App\Models\Series;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Series> */
class SeriesFactory extends Factory
{
    protected $model = Series::class;

    public function definition(): array
    {
        $nameEn = $this->faker->unique()->words(3, true);
        $nameTc = '系列-'.$this->faker->unique()->numerify('###');

        return [
            'vendor_id' => User::factory(),
            'series_name_en' => ucfirst($nameEn),
            'series_name_tc' => $nameTc,
            'slug' => Str::slug($nameEn),
            'description_en' => $this->faker->sentence(10),
            'description_tc' => '這是一個系列說明',
            'thumbnail_image' => null,
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }
}
