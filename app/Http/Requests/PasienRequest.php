<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PasienRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('pasien');
        $noRm = Rule::unique('pasien', 'no_rm');
        $nik = Rule::unique('pasien', 'nik');

        if ($id) {
            $noRm->ignore($id);
            $nik->ignore($id);
        }

        return [
            'no_rm' => ['required', 'string', 'max:255', $noRm],
            'nik' => ['nullable', 'digits:16', $nik],
            'nama_pasien' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'no_rm.required' => 'Nomor rekam medis wajib diisi.',
            'no_rm.unique' => 'Nomor rekam medis sudah digunakan.',
            'nik.digits' => 'NIK harus terdiri dari 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar.',
            'nama_pasien.required' => 'Nama pasien wajib diisi.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
        ];
    }
}
