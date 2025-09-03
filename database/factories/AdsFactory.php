<?php

namespace Database\Factories;

use App\Models\Ads;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class AdsFactory extends Factory
{
    protected $model = Ads::class;

    public function definition(): array
    {
        return [
           'title' => $this->faker->word(),
            'category_id' => $this->faker->numberBetween(1,5),
            'description' => $this->faker->text(),
            'price' => $this->faker->randomFloat(2, 10),
            'image' => $this->faker->imageUrl(),
            'location' => $this->faker->address(),
            'user_id' => User::class,
        ];
    }

    public function withCategory(): static
    {
        return $this->state(fn() =>[
            'category_id' => Category::class
        ]);
    }

    public function withUser() : static
    {
        return $this->state(fn() =>[
            'user_id' => User::class,
        ]);
    }
}
