@extends('layouts.app')

@section('title', 'Detail Tempat Tidur')

@section('content')
<x-page-header title="Detail Tempat Tidur" description="Data lengkap tempat tidur." />

<x-show-card title="Data Tempat Tidur" back-route="tempat_tidur.index"
             :edit-url="route('tempat_tidur.edit', $tempat_tidur)" permission="tempat_tidur">
    <x-show-row label="Nomor Tempat Tidur" :value="$tempat_tidur->nomor_tempat_tidur" />
    <x-show-row label="Kamar" :value="optional($tempat_tidur->kamar)->nama_kamar" />
    <x-show-row label="Kode Kamar" :value="optional($tempat_tidur->kamar)->kode_kamar" />
    <x-show-row label="Status" :value="['tersedia' => 'Tersedia', 'terisi' => 'Terisi', 'perawatan' => 'Perawatan'][$tempat_tidur->status] ?? $tempat_tidur->status" />
</x-show-card>
@endsection
