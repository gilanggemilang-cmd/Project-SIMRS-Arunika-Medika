@extends('layouts.app')

@section('title', 'Tambah Pengguna')

@section('content')
<x-page-header title="Tambah Pengguna" description="Buat akun pengguna dan tentukan rolenya." />

<x-form-card title="Form Data Pengguna" action="{{ route('users.store') }}"
             cancel-route="users.index" submit-label="Simpan Pengguna">
    <x-form-input name="name" label="Nama" required />
    <x-form-input name="email" label="Email" type="email" required />
    <x-form-input name="password" label="Kata Sandi" type="password" required
                  help="Minimal 8 karakter." autocomplete="new-password" />
    <x-form-input name="password_confirmation" label="Konfirmasi Kata Sandi" type="password" required
                  autocomplete="new-password" />
    <x-form-select name="roles" label="Role" required multiple :options="$roles->pluck('name', 'id')"
                   help="Pilih minimal satu role. Gunakan Ctrl/Shift untuk memilih lebih dari satu." />
</x-form-card>
@endsection
