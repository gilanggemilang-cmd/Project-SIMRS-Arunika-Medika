@extends('layouts.app')

@section('title', 'Detail Poli')

@section('content')
<x-page-header title="Detail Poli" description="Data lengkap poliklinik." />

<x-show-card title="Data Poli" back-route="poli.index" :edit-url="route('poli.edit', $poli)" permission="poli">
    <x-show-row label="Nama Poli" :value="$poli->nama_poli" />
    <x-show-row label="Status" :value="$poli->status" type="boolean" />
    <x-show-row label="Jumlah Dokter" :value="$poli->dokter->count()" />
    <x-show-row label="Daftar Dokter" :value="$poli->dokter->pluck('nama_dokter')->join(', ') ?: '-'" full />
    <x-show-row label="Deskripsi" :value="$poli->deskripsi" full />
</x-show-card>
@endsection
