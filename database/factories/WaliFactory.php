<?php

namespace Database\Factories;

use App\Models\Wali;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Wali>
 */
class WaliFactory extends Factory
{
    protected $model = Wali::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('id_ID');

        return [
            'nama' => $faker->name(),
            'hubungan' => $faker->randomElement(['Ayah', 'Ibu', 'Wali']),
            'no_hp' => $faker->numerify('08##########'),
            'email' => $faker->unique()->safeEmail(),
            'alamat' => $faker->address(),
        ];
    }
}
