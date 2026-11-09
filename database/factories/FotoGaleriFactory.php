<?php

namespace Database\Factories;

use App\Models\AlbumGaleri;
use App\Models\FotoGaleri;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<FotoGaleri>
 */
class FotoGaleriFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'album_galeri_id' => AlbumGaleri::factory(),
            'nama_file' => fake()->unique()->bothify('galeri/foto-????-####.jpg'),
            'teks_alternatif' => fake()->sentence(),
            'urutan' => fake()->numberBetween(1, 100),
        ];
    }
}
