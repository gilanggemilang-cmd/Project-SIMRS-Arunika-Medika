<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TempatTidurRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('tempat_tidur');

        $nomor = Rule::unique('tempat_tidur', 'nomor_tempat_tidur')
            ->where(fn ($query) => $query->where('kamar_id', $this->input('kamar_id')));

        if ($id) {
            $nomor->ignore($id);
        }

        return [
            'kamar_id' => ['required', 'exists:kamar,id'],
            'nomor_tempat_tidur' => ['required', 'string', 'max:255', $nomor],
            'status' => ['required', Rule::in(['tersedia', 'terisi', 'perawatan'])],
        ];
    }

    public function messages(): array
    {
        return [
            'kamar_id.required' => 'Kamar wajib dipilih.',
            'kamar_id.exists' => 'Kamar tidak ditemukan.',
            'nomor_tempat_tidur.required' => 'Nomor tempat tidur wajib diisi.',
            'nomor_tempat_tidur.unique' => 'Nomor tempat tidur sudah digunakan pada kamar ini.',
        ];
    }
}
