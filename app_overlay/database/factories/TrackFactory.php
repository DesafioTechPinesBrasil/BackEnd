<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TrackFactory extends Factory
{
    protected $model = \App\Models\Track::class;

    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'youtube_url' => 'https://www.youtube.com/watch?v=' . $this->faker->regexify('[A-Za-z0-9_-]{11}'),
            'plays' => $this->faker->numberBetween(0, 5000),
        ];
    }
}
