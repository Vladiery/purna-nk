<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Anggota;
use App\Support\WilayahAnggota;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanAnggotaRequest extends FormRequest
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
        $anggota = $this->route('anggota');

        return [
            'nomor_anggota' => [
                'required',
                'string',
                'max:50',
                Rule::unique('anggotas', 'nomor_anggota')->ignore($anggota instanceof Anggota ? $anggota->id : null),
            ],
            'nama' => ['required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'wilayah' => ['nullable', 'string', Rule::in(WilayahAnggota::OPTIONS)],
            'telepon' => ['nullable', 'string', 'max:50'],
            'status' => ['required', Rule::in(['aktif', 'nonaktif', 'wafat'])],
            'tampil_di_situs' => ['boolean'],
        ];
    }
}
