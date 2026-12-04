@extends('layouts.app')

@section('title', 'Data Spesialisasi')

@section('content')
<x-page-header title="Data Spesialisasi" description="Master data spesialisasi dokter."
               route="spesialisasi.create" label="Tambah Spesialisasi" permission="spesialisasi.create" />

<x-data-table :columns="[
    ['label' => 'Kode', 'key' => 'kode_spesialisasi'],
    ['label' => 'Nama Spesialisasi', 'key' => 'nama_spesialisasi'],
    ['label' => 'Deskripsi', 'key' => 'deskripsi'],
    ['label' => 'Jumlah Dokter', 'key' => 'dokter_count'],
    ['label' => 'Status', 'key' => 'status', 'type' => 'boolean'],
]" :rows="$spesialisasis" route="spesialisasi" permission="spesialisasi" />
@endsection
