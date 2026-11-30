<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Pengurus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanPengurusRequest extends FormRequest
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
            'nama' => ['required', 'string', 'max:255'],
            'kelompok' => ['required', Rule::in(array_keys(Pengurus::KELOMPOK))],
            'jabatan' => ['required', 'string', 'max:120'],
            'wilayah' => ['nullable', 'required_if:kelompok,koordinator_wilayah', 'string', 'max:160'],
            'bidang' => ['nullable', 'required_if:kelompok,bidang', 'string', 'max:160'],
            'periode' => ['required', 'string', 'max:20'],
            'anggota_id' => ['nullable', 'integer', 'exists:anggotas,id'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hapus_foto' => ['nullable', 'boolean'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'ditampilkan' => ['nullable', 'boolean'],
        ];
    }
}
