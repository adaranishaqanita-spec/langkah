<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSkillRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_skill' => ['required', 'string', 'max:80'],
            'level' => ['required', 'integer', 'between:1,5'],
        ];
    }
}
