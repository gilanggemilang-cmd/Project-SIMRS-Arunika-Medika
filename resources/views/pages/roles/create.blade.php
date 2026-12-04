@extends('layouts.app')

@section('title', 'Tambah Role')

@section('content')
<x-page-header title="Tambah Role" description="Buat role baru dan berikan permission yang sesuai." />

<x-form-card title="Form Data Role" action="{{ route('roles.store') }}"
             cancel-route="roles.index" submit-label="Simpan Role">
    <x-form-input name="name" label="Nama Role" required placeholder="Contoh: Supervisor" />
    <x-form-select name="permissions" label="Permission" multiple :options="$permissions->pluck('name', 'name')"
                   help="Pilih permission yang akan diberikan kepada role ini." />
</x-form-card>
@endsection
