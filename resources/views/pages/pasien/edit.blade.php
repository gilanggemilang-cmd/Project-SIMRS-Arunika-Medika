@extends('layouts.app')

@section('title', 'Ubah Pasien')

@section('content')
<x-page-header title="Ubah Pasien" description="Perbarui data identitas pasien." />

<x-form-card title="Form Data Pasien" action="{{ route('pasien.update', $pasien) }}"
             method="PUT" cancel-route="pasien.index" submit-label="Perbarui Pasien">
    <x-form-input name="no_rm" label="Nomor Rekam Medis" :value="$pasien->no_rm" required />
    <x-form-input name="nik" label="NIK" :value="$pasien->nik" required help="16 digit angka sesuai KTP." />
    <x-form-input name="nama_pasien" label="Nama Pasien" :value="$pasien->nama_pasien" required />
    <x-form-input name="tanggal_lahir" label="Tanggal Lahir" type="date"
                  :value="optional($pasien->tanggal_lahir)->format('Y-m-d')" />
    <x-form-select name="jenis_kelamin" label="Jenis Kelamin" required
                   :options="['L' => 'Laki-laki', 'P' => 'Perempuan']"
                   :selected="$pasien->jenis_kelamin" />
    <x-form-input name="no_telepon" label="Nomor Telepon" :value="$pasien->no_telepon" />
    <x-form-textarea name="alamat" label="Alamat" :value="$pasien->alamat" />
</x-form-card>
@endsection
