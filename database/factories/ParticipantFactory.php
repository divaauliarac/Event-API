<?php

namespace Database\Factories;

use App\Models\Participant;
use App\Models\Event;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\Factory;

class ParticipantFactory extends Factory
{
    protected $model = Participant::class;

    public function definition(): array
    {
        return [
            'id' => (string) Str::uuid(),
            'event_id' => Event::inRandomOrder()->first()->id,
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'registered_at' => now(),
        ];
    }
}
