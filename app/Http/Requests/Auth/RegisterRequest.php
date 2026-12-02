<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'min:3', 'max:30', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'email', 'max:120', 'unique:users,email'],
            'sekolah' => ['required', 'string', 'max:120'],
            'kelas' => ['required', 'string', 'max:20'],
            'nisn' => ['required', 'digits_between:5,20'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'terms' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.unique' => 'Username sudah digunakan.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, dan tanda hubung.',
            'email.unique' => 'Email sudah terdaftar.',
            'nisn.digits_between' => 'NISN harus berupa angka.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min' => 'Password minimal 8 karakter.',
            'terms.accepted' => 'Kamu harus menyetujui kebijakan layanan LANGKAH.',
        ];
    }
}
