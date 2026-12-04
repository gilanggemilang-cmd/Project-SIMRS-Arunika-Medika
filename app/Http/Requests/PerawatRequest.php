<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PerawatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('perawat');
        $noStr = Rule::unique('perawat', 'no_str');
        $userId = Rule::unique('perawat', 'user_id');

        if ($id) {
            $noStr->ignore($id);
            $userId->ignore($id);
        }

        return [
            'user_id' => ['nullable', 'exists:users,id', $userId],
            'nama_perawat' => ['required', 'string', 'max:255'],
            'no_str' => ['nullable', 'string', 'max:255', $noStr],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'status' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_perawat.required' => 'Nama perawat wajib diisi.',
            'no_str.unique' => 'Nomor STR sudah digunakan.',
            'user_id.exists' => 'Akun pengguna tidak ditemukan.',
            'user_id.unique' => 'Akun tersebut sudah terhubung ke data perawat lain.',
        ];
    }
}
