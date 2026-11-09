<?php

namespace Database\Factories;

use App\Models\AlbumGaleri;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AlbumGaleri>
 */
class AlbumGaleriFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'judul' => fake()->sentence(4),
            'slug' => fake()->unique()->slug(),
            'kategori' => fake()->randomElement(['Kegiatan', 'Kenangan lama']),
            'deskripsi' => fake()->optional()->paragraph(),
            'tanggal_album' => fake()->dateTimeBetween('-15 years', 'now')->format('Y-m-d'),
            'lokasi' => fake()->optional()->randomElement(['Pusat', 'Korwil II', 'Korwil IV']),
            'sampul' => null,
        ];
    }
}
