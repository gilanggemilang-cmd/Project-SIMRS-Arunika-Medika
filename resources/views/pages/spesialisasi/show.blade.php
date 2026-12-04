@extends('layouts.app')

@section('title', 'Detail Spesialisasi')

@section('content')
<x-page-header title="Detail Spesialisasi" description="Data lengkap spesialisasi dokter." />

<x-show-card title="Data Spesialisasi" back-route="spesialisasi.index"
             :edit-url="route('spesialisasi.edit', $spesialisasi)" permission="spesialisasi">
    <x-show-row label="Kode Spesialisasi" :value="$spesialisasi->kode_spesialisasi" />
    <x-show-row label="Nama Spesialisasi" :value="$spesialisasi->nama_spesialisasi" />
    <x-show-row label="Status" :value="$spesialisasi->status" type="boolean" />
    <x-show-row label="Jumlah Dokter" :value="$spesialisasi->dokter->count()" />
    <x-show-row label="Daftar Dokter" :value="$spesialisasi->dokter->pluck('nama_dokter')->join(', ') ?: '-'" full />
    <x-show-row label="Deskripsi" :value="$spesialisasi->deskripsi" full />
</x-show-card>
@endsection
