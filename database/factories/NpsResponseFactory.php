<?php

namespace Multek\Nps\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Multek\Nps\Models\NpsResponse;
use Multek\Nps\Models\NpsSurvey;

class NpsResponseFactory extends Factory
{
    protected $model = NpsResponse::class;

    public function definition(): array
    {
        return [
            'nps_survey_id' => NpsSurvey::factory(),
            'user_id' => null,
            'score' => $this->faker->numberBetween(0, 10),
            'comment' => $this->faker->optional()->sentence(),
            'metadata' => null,
        ];
    }

    public function promoter(): static
    {
        return $this->state(['score' => $this->faker->numberBetween(9, 10)]);
    }

    public function passive(): static
    {
        return $this->state(['score' => $this->faker->numberBetween(7, 8)]);
    }

    public function detractor(): static
    {
        return $this->state(['score' => $this->faker->numberBetween(0, 6)]);
    }
}
