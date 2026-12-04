@extends('layouts.app')

@section('title', 'Detail Dokter')

@section('content')
<x-page-header title="Detail Dokter" description="Data lengkap dokter dan relasinya." />

<x-show-card title="Data Dokter" back-route="dokter.index" :edit-url="route('dokter.edit', $dokter)" permission="dokter">
    <x-show-row label="Nama Dokter" :value="$dokter->nama_dokter" />
    <x-show-row label="Nomor SIP" :value="$dokter->no_sip" />
    <x-show-row label="Poli" :value="optional($dokter->poli)->nama_poli" />
    <x-show-row label="Spesialisasi" :value="$dokter->spesialisasiLabel()" />
    <x-show-row label="Nomor Telepon" :value="$dokter->no_telepon" />
    <x-show-row label="Akun Pengguna" :value="optional($dokter->user)->email" />
    <x-show-row label="Status" :value="$dokter->status" type="boolean" />
    <x-show-row label="Alamat" :value="$dokter->alamat" full />
</x-show-card>
@endsection
