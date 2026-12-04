<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KamarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('kamar');
        $kode = Rule::unique('kamar', 'kode_kamar');

        if ($id) {
            $kode->ignore($id);
        }

        return [
            'kode_kamar' => ['required', 'string', 'max:255', $kode],
            'nama_kamar' => ['required', 'string', 'max:255'],
            'kelas' => ['required', Rule::in(['vip', 'kelas_1', 'kelas_2', 'kelas_3'])],
            'kapasitas' => ['required', 'integer', 'min:1'],
            'harga_per_hari' => ['required', 'numeric', 'min:0'],
            'status' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_kamar.required' => 'Kode kamar wajib diisi.',
            'kode_kamar.unique' => 'Kode kamar sudah digunakan.',
            'nama_kamar.required' => 'Nama kamar wajib diisi.',
            'kelas.required' => 'Kelas kamar wajib dipilih.',
            'kapasitas.min' => 'Kapasitas minimal 1.',
            'harga_per_hari.numeric' => 'Harga per hari harus berupa angka.',
        ];
    }
}
