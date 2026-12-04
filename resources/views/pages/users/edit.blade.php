@extends('layouts.app')

@section('title', 'Ubah Pengguna')

@section('content')
<x-page-header title="Ubah Pengguna" description="Perbarui data akun dan role pengguna." />

<x-form-card title="Form Data Pengguna" action="{{ route('users.update', $user) }}"
             method="PUT" cancel-route="users.index" submit-label="Perbarui Pengguna">
    <x-form-input name="name" label="Nama" :value="$user->name" required />
    <x-form-input name="email" label="Email" type="email" :value="$user->email" required />
    <x-form-input name="password" label="Kata Sandi Baru" type="password"
                  help="Kosongkan jika tidak ingin mengubah kata sandi. Minimal 8 karakter." autocomplete="new-password" />
    <x-form-input name="password_confirmation" label="Konfirmasi Kata Sandi Baru" type="password"
                  autocomplete="new-password" />
    <x-form-select name="roles" label="Role" required multiple :options="$roles->pluck('name', 'id')"
                   :selected="$selectedRoles" help="Pilih minimal satu role." />
</x-form-card>
@endsection
