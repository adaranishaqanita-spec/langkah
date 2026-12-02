<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CareerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_karier' => ['required', 'string', 'max:120'],
            'bidang' => ['required', 'string', 'max:80'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'skill' => ['required', 'string', 'max:500'],
        ];
    }
}
