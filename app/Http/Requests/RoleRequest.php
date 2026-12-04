<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $role = $this->route('role');
        $name = Rule::unique('roles', 'name')
            ->where(fn ($query) => $query->where('guard_name', 'web'));

        if ($role) {
            $name->ignore($role);
        }

        return [
            'name' => ['required', 'string', 'max:255', $name],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['required', 'string', 'exists:permissions,name,guard_name,web'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama role wajib diisi.',
            'name.unique' => 'Nama role sudah digunakan.',
            'permissions.*.exists' => 'Salah satu permission tidak ditemukan.',
        ];
    }
}
