<?php

namespace Database\Factories;
use App\Models\Ads;
use Illuminate\Database\Eloquent\Factories\Factory;

class CategoryFactory extends Factory {
    //protected $model = Ads::class;
    public function definition(): array
    {
        return [
            "name" => $this->faker->word(),
        ];
    }
}
