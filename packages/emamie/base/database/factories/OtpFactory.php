<?php

namespace Emamie\Base\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Otp>
 */
class OtpFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'mobile' => $this->faker->numerify('09#########'),
            'code' => $this->faker->numerify('######'),
            'is_verify' => false,
            'project' => $this->faker->randomElement(['admin', 'noorolhoda', 'ziarat', 'quran', 'khadem', 'khademyar']),
            'device' => $this->faker->randomElement(['web', 'android', 'ios']),
            'ip' => $this->faker->ipv4(),
            'hit' => 0,
            'expire_at' => now()->addMinutes(5),
        ];
    }
}
