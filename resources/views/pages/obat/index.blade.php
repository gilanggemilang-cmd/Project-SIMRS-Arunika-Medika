@extends('layouts.app')

@section('title', 'Data Obat')

@section('content')
<x-page-header title="Data Obat" description="Kelola stok, harga, dan status obat."
               route="obat.create" label="Tambah Obat" permission="obat.create" />

<x-data-table :columns="[
    ['label' => 'Kode Obat', 'key' => 'kode_obat'],
    ['label' => 'Nama Obat', 'key' => 'nama_obat'],
    ['label' => 'Kategori', 'key' => 'kategori'],
    ['label' => 'Satuan', 'key' => 'satuan'],
    ['label' => 'Stok', 'key' => 'stok'],
    ['label' => 'Harga', 'key' => 'harga', 'type' => 'currency'],
    ['label' => 'Status', 'key' => 'status', 'type' => 'boolean'],
]" :rows="$obats" route="obat" permission="obat" />
@endsection
