<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DokterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('dokter');
        $noSip = Rule::unique('dokter', 'no_sip');
        $userId = Rule::unique('dokter', 'user_id');

        if ($id) {
            $noSip->ignore($id);
            $userId->ignore($id);
        }

        return [
            'poli_id' => ['required', 'exists:poli,id'],
            'spesialisasi_id' => ['nullable', 'exists:spesialisasi,id'],
            'user_id' => ['nullable', 'exists:users,id', $userId],
            'nama_dokter' => ['required', 'string', 'max:255'],
            'no_sip' => ['required', 'string', 'max:255', $noSip],
            'spesialisasi' => ['nullable', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'status' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'poli_id.required' => 'Poli wajib dipilih.',
            'poli_id.exists' => 'Poli tidak ditemukan.',
            'user_id.exists' => 'Akun pengguna tidak ditemukan.',
            'user_id.unique' => 'Akun pengguna ini sudah terhubung dengan dokter lain.',
            'nama_dokter.required' => 'Nama dokter wajib diisi.',
            'no_sip.required' => 'Nomor SIP wajib diisi.',
            'no_sip.unique' => 'Nomor SIP sudah digunakan.',
        ];
    }
}
