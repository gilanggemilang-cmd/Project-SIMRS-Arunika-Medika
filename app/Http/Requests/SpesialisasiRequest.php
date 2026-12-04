<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SpesialisasiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('spesialisasi');
        $kode = Rule::unique('spesialisasi', 'kode_spesialisasi');
        $nama = Rule::unique('spesialisasi', 'nama_spesialisasi');

        if ($id) {
            $kode->ignore($id);
            $nama->ignore($id);
        }

        return [
            'kode_spesialisasi' => ['required', 'string', 'max:50', $kode],
            'nama_spesialisasi' => ['required', 'string', 'max:255', $nama],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_spesialisasi.required' => 'Kode spesialisasi wajib diisi.',
            'kode_spesialisasi.unique' => 'Kode spesialisasi sudah digunakan.',
            'nama_spesialisasi.required' => 'Nama spesialisasi wajib diisi.',
            'nama_spesialisasi.unique' => 'Nama spesialisasi sudah terdaftar.',
        ];
    }
}
