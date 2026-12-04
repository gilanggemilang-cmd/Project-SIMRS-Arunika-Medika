@extends('layouts.app')

@section('title', 'Data Tempat Tidur')

@section('content')
<x-page-header title="Data Tempat Tidur" description="Kelola tempat tidur pada setiap kamar."
               route="tempat_tidur.create" label="Tambah Tempat Tidur" permission="tempat_tidur.create" />

<x-data-table :columns="[
    ['label' => 'Nomor Tempat Tidur', 'key' => 'nomor_tempat_tidur'],
    ['label' => 'Kamar', 'key' => 'kamar.nama_kamar'],
    ['label' => 'Kode Kamar', 'key' => 'kamar.kode_kamar'],
    ['label' => 'Status', 'key' => 'status', 'type' => 'badge', 'map' => ['tersedia' => 'Tersedia', 'terisi' => 'Terisi', 'perawatan' => 'Perawatan']],
]" :rows="$tempatTidurs" route="tempat_tidur" permission="tempat_tidur" />
@endsection
