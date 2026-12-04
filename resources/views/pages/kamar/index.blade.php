@extends('layouts.app')

@section('title', 'Data Kamar')

@section('content')
<x-page-header title="Data Kamar" description="Kelola kamar rawat inap dan harganya."
               route="kamar.create" label="Tambah Kamar" permission="kamar.create" />

<x-data-table :columns="[
    ['label' => 'Kode Kamar', 'key' => 'kode_kamar'],
    ['label' => 'Nama Kamar', 'key' => 'nama_kamar'],
    ['label' => 'Kelas', 'key' => 'kelas_label', 'type' => 'badge'],
    ['label' => 'Kapasitas', 'key' => 'kapasitas'],
    ['label' => 'Tempat Tidur', 'key' => 'tempat_tidur_count'],
    ['label' => 'Harga/Hari', 'key' => 'harga_per_hari', 'type' => 'currency'],
    ['label' => 'Status', 'key' => 'status', 'type' => 'boolean'],
]" :rows="$kamars" route="kamar" permission="kamar" />
@endsection
