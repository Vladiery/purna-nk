<?php

namespace Database\Factories;

use App\Models\Anggota;
use App\Support\WilayahAnggota;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Anggota>
 */
class AnggotaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nomor = 'A-'.str_pad((string) fake()->unique()->numberBetween(100, 9999), 4, '0', STR_PAD_LEFT);

        return [
            'nomor_anggota' => $nomor,
            'wilayah' => fake()->randomElement(WilayahAnggota::OPTIONS),
            'nama' => fake()->name(),
            'alamat' => fake()->optional()->address(),
            'telepon' => '08'.fake()->numerify('##-####-####'),
            'status' => 'aktif',
            'tampil_di_situs' => fake()->boolean(60),
        ];
    }
}
