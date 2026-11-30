<?php

declare(strict_types=1);

namespace App\Http\Requests\Admin;

use App\Models\Dokumen;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SimpanDokumenRequest extends FormRequest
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
            'kategori' => ['required', 'string', Rule::in(Dokumen::KATEGORI)],
            'nomor_dokumen' => ['nullable', 'string', 'max:120'],
            'tanggal_dokumen' => ['required', 'date'],
            'berlaku_sampai' => ['nullable', 'date', 'after_or_equal:tanggal_dokumen'],
            'deskripsi' => ['nullable', 'string', 'max:2000'],
            'ditampilkan' => ['required', 'boolean'],
            'berkas' => [$this->isMethod('POST') ? 'required' : 'nullable', 'file', 'mimes:pdf,doc,docx,xls,xlsx', 'extensions:pdf,doc,docx,xls,xlsx', 'max:10240'],
        ];
    }
}
