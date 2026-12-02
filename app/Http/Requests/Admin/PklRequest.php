<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class PklRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_perusahaan' => ['required', 'string', 'max:120'],
            'posisi' => ['required', 'string', 'max:120'],
            'lokasi' => ['required', 'string', 'max:120'],
            'periode' => ['required', 'string', 'max:80'],
            'persyaratan' => ['required', 'string', 'max:2000'],
            'deskripsi' => ['required', 'string', 'max:2000'],
            'fasilitas' => ['nullable', 'string', 'max:1000'],
            'kontak' => ['nullable', 'string', 'max:120'],
            'status' => ['required', 'in:tersedia,ditutup'],
        ];
    }
}
