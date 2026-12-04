@extends('layouts.app')

@section('title', 'Data Dokter')

@section('content')
<x-page-header title="Data Dokter" description="Kelola data dokter, poli, dan spesialisasinya."
               route="dokter.create" label="Tambah Dokter" permission="dokter.create" />

<x-data-table :columns="[
    ['label' => 'Nama Dokter', 'key' => 'nama_dokter'],
    ['label' => 'Poli', 'key' => 'poli.nama_poli'],
    ['label' => 'Spesialisasi', 'key' => 'spesialisasi_label'],
    ['label' => 'No. SIP', 'key' => 'no_sip'],
    ['label' => 'Telepon', 'key' => 'no_telepon'],
    ['label' => 'Status', 'key' => 'status', 'type' => 'boolean'],
]" :rows="$dokters" route="dokter" permission="dokter" />
@endsection
