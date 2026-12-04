<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ObatRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('obat');
        $kode = Rule::unique('obat', 'kode_obat');

        if ($id) {
            $kode->ignore($id);
        }

        return [
            'kode_obat' => ['required', 'string', 'max:255', $kode],
            'nama_obat' => ['required', 'string', 'max:255'],
            'kategori' => ['nullable', 'string', 'max:255'],
            'satuan' => ['required', 'string', 'max:255'],
            'stok' => ['required', 'integer', 'min:0'],
            'harga' => ['required', 'numeric', 'min:0'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'kode_obat.required' => 'Kode obat wajib diisi.',
            'kode_obat.unique' => 'Kode obat sudah digunakan.',
            'nama_obat.required' => 'Nama obat wajib diisi.',
            'satuan.required' => 'Satuan wajib diisi.',
            'stok.min' => 'Stok tidak boleh negatif.',
            'harga.min' => 'Harga tidak boleh negatif.',
        ];
    }
}
