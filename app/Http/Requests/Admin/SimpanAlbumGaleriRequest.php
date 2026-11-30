<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SimpanAlbumGaleriRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'in:Kegiatan,Kenangan lama'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'tanggal_album' => ['required', 'date'],
            'lokasi' => ['nullable', 'string', 'max:120'],
            'sampul' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'foto' => ['nullable', 'array', 'max:30'],
            'foto.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'sampul_foto_id' => ['nullable', 'integer'],
        ];
    }
}
