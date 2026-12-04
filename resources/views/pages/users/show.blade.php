@extends('layouts.app')

@section('title', 'Detail Pengguna')

@section('content')
<x-page-header title="Detail Pengguna" description="Data akun pengguna dan role yang dimiliki." />

<x-show-card title="Data Pengguna" back-route="users.index" :edit-url="route('users.edit', $user)" permission="users">
    <x-show-row label="Nama" :value="$user->name" />
    <x-show-row label="Email" :value="$user->email" />
    <x-show-row label="Role" :value="$user->roles" type="roles" />
    <x-show-row label="Permission Langsung" :value="$user->permissions" type="roles" />
    <x-show-row label="Dibuat" :value="$user->created_at" type="date" />
</x-show-card>
@endsection
