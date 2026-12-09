<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class SimpanKontakSitusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->can('kelola pengaturan') ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
            'telepon' => ['required', 'string', 'max:60'],
            'whatsapp' => ['required', 'string', 'max:20'],
            'jam_layanan' => ['required', 'string', 'max:120'],
            'alamat_sekretariat' => ['required', 'string', 'max:5000'],
        ];
    }
}
