<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class SimpanHeroBerandaRequest extends FormRequest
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
            'hero_label' => ['required', 'string', 'max:80'],
            'hero_title' => ['required', 'string', 'max:180'],
            'hero_text' => ['required', 'string', 'max:2000'],
            'hero_button' => ['required', 'string', 'max:100'],
            'hero_href' => ['required', 'string', 'max:2048'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    /**
     * Ensure the hero button only links to a local path or a secure external URL.
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $tautan = $this->string('hero_href')->toString();

            $pathLokal = str_starts_with($tautan, '/')
                && ! str_starts_with($tautan, '//')
                && ! str_starts_with($tautan, '/\\')
                && ! str_contains($tautan, '\\');
            $urlHttps = filter_var($tautan, FILTER_VALIDATE_URL) && parse_url($tautan, PHP_URL_SCHEME) === 'https';

            if ($tautan !== '' && ! $pathLokal && ! $urlHttps) {
                $validator->errors()->add('hero_href', 'Tautan harus berupa path situs (diawali /) atau URL HTTPS.');
            }
        }];
    }
}
