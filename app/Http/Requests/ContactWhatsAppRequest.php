<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactWhatsAppRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'min:2', 'max:100'],
            'keperluan' => ['required', 'string', 'min:3', 'max:100'],
            'pesan' => ['required', 'string', 'min:5', 'max:500'],
        ];
    }
}
