@extends('layouts.app')

@section('title', 'Data Poli')

@section('content')
<x-page-header title="Data Poli" description="Kelola poliklinik yang tersedia di rumah sakit."
               route="poli.create" label="Tambah Poli" permission="poli.create" />

<x-data-table :columns="[
    ['label' => 'Nama Poli', 'key' => 'nama_poli'],
    ['label' => 'Deskripsi', 'key' => 'deskripsi'],
    ['label' => 'Jumlah Dokter', 'key' => 'dokter_count'],
    ['label' => 'Status', 'key' => 'status', 'type' => 'boolean'],
]" :rows="$polis" route="poli" permission="poli" />
@endsection
