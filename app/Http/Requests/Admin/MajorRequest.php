<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MajorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('nama_jurusan')) {
            $this->merge(['slug' => Str::slug($this->nama_jurusan)]);
        }
    }

    public function rules(): array
    {
        $major = $this->route('major');

        return [
            'nama_jurusan' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:120', Rule::unique('majors', 'slug')->ignore($major)],
            'bidang' => ['required', 'string', 'max:80'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'skill' => ['required', 'string', 'max:500'],
        ];
    }
}
