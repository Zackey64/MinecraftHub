<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->userName(),
            'password' => 'password',
            'is_admin' => false,
            'java_name' => null,
            'java_uuid' => null,
            'bedrock_name' => null,
            'bedrock_uuid' => null,
            'remember_token' => Str::random(10),
        ];
    }
}
