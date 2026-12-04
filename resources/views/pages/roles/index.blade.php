@extends('layouts.app')

@section('title', 'Manajemen Role')

@section('content')
<x-page-header title="Manajemen Role" description="Kelola role dan hak akses menggunakan Spatie Permission."
               route="roles.create" label="Tambah Role" permission="roles.create" />

<x-data-table :columns="[
    ['label' => 'Nama Role', 'key' => 'name'],
    ['label' => 'Jumlah Permission', 'key' => 'permissions_count'],
    ['label' => 'Jumlah Pengguna', 'key' => 'users_count'],
    ['label' => 'Dibuat', 'key' => 'created_at', 'type' => 'date'],
]" :rows="$roles" route="roles" permission="roles" />
@endsection
