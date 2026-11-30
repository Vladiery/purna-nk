<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ImporAnggotaRequest extends FormRequest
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
            'berkas' => ['nullable', 'file', 'mimes:csv,txt,xlsx', 'extensions:csv,txt,xlsx', 'max:5120'],
            'anggota_batch' => ['nullable', 'array', 'max:500'],
            'anggota_batch.*.nomor_anggota' => ['nullable', 'string', 'max:50'],
            'anggota_batch.*.nama' => ['nullable', 'string', 'max:255'],
            'anggota_batch.*.alamat' => ['nullable', 'string', 'max:255'],
            'anggota_batch.*.telepon' => ['nullable', 'string', 'max:50'],
            'anggota_batch.*.wilayah' => ['nullable', 'string', 'max:160'],
            'anggota_batch.*.status' => ['nullable', Rule::in(['aktif', 'nonaktif', 'wafat'])],
            'anggota_batch.*.tampil_di_situs' => ['nullable', 'boolean'],
        ];
    }
}
