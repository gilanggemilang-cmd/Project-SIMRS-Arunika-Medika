@extends('layouts.app')

@section('title', 'Detail Perawat')

@section('content')
<x-page-header title="Detail Perawat" description="Data lengkap perawat." />

<x-show-card title="Data Perawat" back-route="perawat.index" :edit-url="route('perawat.edit', $perawat)" permission="perawat">
    <x-show-row label="Nama Perawat" :value="$perawat->nama_perawat" />
    <x-show-row label="Nomor STR" :value="$perawat->no_str" />
    <x-show-row label="Nomor Telepon" :value="$perawat->no_telepon" />
    <x-show-row label="Akun Pengguna" :value="optional($perawat->user)->email" />
    <x-show-row label="Status" :value="$perawat->status" type="boolean" />
</x-show-card>
@endsection
