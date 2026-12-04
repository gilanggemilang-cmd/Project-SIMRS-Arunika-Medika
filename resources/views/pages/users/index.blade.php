@extends('layouts.app')

@section('title', 'Manajemen Pengguna')

@section('content')
<x-page-header title="Manajemen Pengguna" description="Kelola akun dan role pengguna sistem."
               route="users.create" label="Tambah Pengguna" permission="users.create" />

<x-data-table :columns="[
    ['label' => 'Nama', 'key' => 'name'],
    ['label' => 'Email', 'key' => 'email'],
    ['label' => 'Role', 'key' => 'roles', 'type' => 'roles'],
    ['label' => 'Dibuat', 'key' => 'created_at', 'type' => 'date'],
]" :rows="$users" route="users" permission="users" />
@endsection
