@extends('layouts.app')

@section('title', 'Data Pasien')

@section('content')
<x-page-header title="Data Pasien" description="Kelola identitas dan data dasar pasien."
               route="pasien.create" label="Tambah Pasien" permission="pasien.create" />

<x-data-table :columns="[
    ['label' => 'No. RM', 'key' => 'no_rm'],
    ['label' => 'Nama Pasien', 'key' => 'nama_pasien'],
    ['label' => 'NIK', 'key' => 'nik'],
    ['label' => 'Jenis Kelamin', 'key' => 'jenis_kelamin', 'type' => 'badge', 'map' => ['L' => 'Laki-laki', 'P' => 'Perempuan']],
    ['label' => 'Telepon', 'key' => 'no_telepon'],
    ['label' => 'Tanggal Lahir', 'key' => 'tanggal_lahir', 'type' => 'date'],
]" :rows="$pasiens" route="pasien" permission="pasien" />
@endsection
