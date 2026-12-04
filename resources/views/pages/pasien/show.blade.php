@extends('layouts.app')

@section('title', 'Detail Pasien')

@section('content')
<x-page-header title="Detail Pasien" description="Data lengkap pasien." />

<x-show-card title="Data Pasien" back-route="pasien.index" :edit-url="route('pasien.edit', $pasien)" permission="pasien">
    <x-show-row label="Nomor Rekam Medis" :value="$pasien->no_rm" />
    <x-show-row label="NIK" :value="$pasien->nik" />
    <x-show-row label="Nama Pasien" :value="$pasien->nama_pasien" />
    <x-show-row label="Jenis Kelamin" :value="$pasien->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan'" />
    <x-show-row label="Tanggal Lahir" :value="$pasien->tanggal_lahir" type="date" />
    <x-show-row label="Nomor Telepon" :value="$pasien->no_telepon" />
    <x-show-row label="Alamat" :value="$pasien->alamat" full />
</x-show-card>
@endsection
