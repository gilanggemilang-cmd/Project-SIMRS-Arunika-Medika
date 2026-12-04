@extends('layouts.app')

@section('title', 'Ubah Role')

@section('content')
<x-page-header title="Ubah Role" description="Perbarui nama role dan daftar permissionnya." />

<x-form-card title="Form Data Role" action="{{ route('roles.update', $role) }}"
             method="PUT" cancel-route="roles.index" submit-label="Perbarui Role">
    <x-form-input name="name" label="Nama Role" :value="$role->name" required />
    <x-form-select name="permissions" label="Permission" multiple :options="$permissions->pluck('name', 'name')"
                   :selected="$selectedPermissions" help="Pilih permission yang akan diberikan kepada role ini." />
</x-form-card>
@endsection
