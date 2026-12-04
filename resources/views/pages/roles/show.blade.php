@extends('layouts.app')

@section('title', 'Detail Role')

@section('content')
<x-page-header title="Detail Role" description="Data role dan permission yang diberikan." />

<x-show-card title="Data Role" back-route="roles.index" :edit-url="route('roles.edit', $role)" permission="roles">
    <x-show-row label="Nama Role" :value="$role->name" />
    <x-show-row label="Guard" :value="$role->guard_name" />
    <x-show-row label="Jumlah Pengguna" :value="$role->users->count()" />
    <x-show-row label="Jumlah Permission" :value="$role->permissions->count()" />
    <x-show-row label="Daftar Permission" :value="$role->permissions" type="roles" full />
</x-show-card>
@endsection
