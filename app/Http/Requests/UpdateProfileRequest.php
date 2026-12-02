<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nisn' => $this->filled('nisn') ? preg_replace('/\D+/', '', (string) $this->nisn) : null,
            'no_telepon' => $this->filled('no_telepon') ? preg_replace('/\D+/', '', (string) $this->no_telepon) : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email,'.$this->user()->id],
            'nisn' => ['nullable', 'digits_between:5,20'],
            'no_telepon' => ['nullable', 'digits_between:9,15'],
            'sekolah' => ['required', 'string', 'max:120'],
            'kelas' => ['required', 'string', 'max:20'],
            'tahun_masuk' => ['nullable', 'integer', 'min:2000', 'max:'.(date('Y') + 1)],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'minat' => ['nullable', 'string', 'max:500'],
            'keahlian' => ['nullable', 'string', 'max:500'],
            'gaya_belajar' => ['nullable', 'in:Visual,Auditori,Kinestetik,Membaca/Menulis'],
            'tujuan_karier' => ['nullable', 'string', 'max:500'],
            'bio' => ['nullable', 'string', 'max:600'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.unique' => 'Email sudah digunakan akun lain.',
            'nisn.digits_between' => 'NISN harus berupa angka.',
            'no_telepon.digits_between' => 'Nomor telepon harus berupa angka.',
            'sekolah.required' => 'Asal sekolah wajib diisi.',
            'kelas.required' => 'Kelas wajib diisi.',
            'foto.mimes' => 'Format foto harus JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ];
    }
}
