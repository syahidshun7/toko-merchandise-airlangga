<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'badge' => ['nullable', 'string', 'max:60'],
            'highlight' => ['nullable', 'string', 'max:150'],
            'button_label' => ['nullable', 'string', 'max:60'],
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:240'],
            'link' => ['nullable', 'string', 'max:500', function ($attribute, $value, $fail) {
                if (! preg_match('~^(https?://[^\s]+|/(?!/)[^\s]*|\#[a-zA-Z0-9_-]+)$~D', $value)) {
                    $fail('Gunakan tautan HTTP/HTTPS, path lokal /katalog, atau #etalase.');
                }
            }],
            'sort_order' => ['required', 'integer', 'min:0', 'max:10000'],
            'is_active' => ['required', 'boolean'],
            'image' => [
                $this->route('banner') ? 'nullable' : 'required',
                'image', 'mimes:jpg,jpeg,png,webp', 'max:4096',
            ],
        ];
    }
}
