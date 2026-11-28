<?php

namespace Database\Factories;

use App\Models\Siswa;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Siswa>
 */
class SiswaFactory extends Factory
{
    protected $model = Siswa::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $faker = fake('id_ID');
        $jenjang = $faker->randomElement(['TK', 'SD']);

        // TK spans ages 4-6, SD spans 7-13, so the birth date stays believable.
        $umurMinimum = $jenjang === 'TK' ? 4 : 7;
        $umurMaksimum = $jenjang === 'TK' ? 6 : 13;

        return [
            'nis' => $faker->unique()->numerify('##########'),
            'nisn' => $faker->unique()->numerify('##########'),
            'nama' => $faker->name(),
            'jenis_kelamin' => $faker->randomElement(['L', 'P']),
            'tempat_lahir' => $faker->city(),
            'tgl_lahir' => $faker->dateTimeBetween("-{$umurMaksimum} years", "-{$umurMinimum} years")->format('Y-m-d'),
            'agama' => $faker->randomElement(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu']),
            'alamat' => $faker->address(),
            'tgl_masuk' => $faker->dateTimeBetween('-3 years', 'now')->format('Y-m-d'),
            'wali_id' => null,
            'jenjang' => $jenjang,
            'status' => 'aktif',
        ];
    }
}
