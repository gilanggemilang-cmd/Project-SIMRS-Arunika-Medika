@extends('layouts.app')

@section('title', 'Data Perawat')

@section('content')
<x-page-header title="Data Perawat" description="Kelola data perawat dan akun pengguna terkait."
               route="perawat.create" label="Tambah Perawat" permission="perawat.create" />

<x-data-table :columns="[
    ['label' => 'Nama Perawat', 'key' => 'nama_perawat'],
    ['label' => 'No. STR', 'key' => 'no_str'],
    ['label' => 'Akun Pengguna', 'key' => 'user.email'],
    ['label' => 'Telepon', 'key' => 'no_telepon'],
    ['label' => 'Status', 'key' => 'status', 'type' => 'boolean'],
]" :rows="$perawats" route="perawat" permission="perawat" />
@endsection
