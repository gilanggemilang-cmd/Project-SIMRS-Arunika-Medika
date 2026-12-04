@extends('layouts.app')

@section('title', 'Tambah Pasien')

@section('content')
<x-page-header title="Tambah Pasien" description="Isi data identitas pasien dengan benar." />

<x-form-card title="Form Data Pasien" action="{{ route('pasien.store') }}"
             cancel-route="pasien.index" submit-label="Simpan Pasien">
    <x-form-input name="no_rm" label="Nomor Rekam Medis" required />
    <x-form-input name="nik" label="NIK" required help="16 digit angka sesuai KTP." />
    <x-form-input name="nama_pasien" label="Nama Pasien" required />
    <x-form-input name="tanggal_lahir" label="Tanggal Lahir" type="date" />
    <x-form-select name="jenis_kelamin" label="Jenis Kelamin" required
                   :options="['L' => 'Laki-laki', 'P' => 'Perempuan']" />
    <x-form-input name="no_telepon" label="Nomor Telepon" />
    <x-form-textarea name="alamat" label="Alamat" />
</x-form-card>
@endsection
