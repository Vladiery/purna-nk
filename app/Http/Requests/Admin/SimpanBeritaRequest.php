<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SimpanBeritaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'judul' => ['required', 'string', 'max:180'],
            'kategori' => ['required', 'in:Duka,Sakit,Acara,Informasi'],
            'isi' => ['required', 'string', 'max:30000'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'lokasi' => ['nullable', 'string', 'max:120'],
            'tanggal' => ['required', 'date'],
            'status' => ['required', 'in:draft,terbit'],
            'informasi_tambahan' => ['nullable', 'array', 'max:10'],
            'informasi_tambahan.*.label' => ['nullable', 'string', 'max:80'],
            'informasi_tambahan.*.nilai' => ['nullable', 'string', 'max:240'],
        ];
    }
}
