<?php

namespace Database\Seeders;

use App\Models\Dokter;
use App\Models\Poli;
use App\Models\Spesialisasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MasterDataSeeder extends Seeder
{
    /** @var list<string> */
    private const POLI = [
        'Poli Umum',
        'Poli Gigi',
        'Poli Anak',
        'Poli Kandungan',
        'Poli Jantung',
        'Poli Penyakit Dalam',
        'Poli Saraf',
        'Poli Mata',
    ];

    /** @var list<string> */
    private const SPESIALISASI = [
        'Umum',
        'Anak',
        'Kandungan',
        'Jantung',
        'Penyakit Dalam',
        'Saraf',
        'Mata',
        'Bedah',
        'Gigi',
    ];

    /**
     * Nama lama yang setara dengan master baru. Dipakai agar data yang sudah
     * terhubung ke dokter tidak digandakan.
     *
     * @var array<string, list<string>>
     */
    private const ALIAS_SPESIALISASI = [
        'Jantung' => ['Dokter Spesialis Jantung'],
    ];

    public function run(): void
    {
        $this->seedPoli();
        $this->seedSpesialisasi();
    }

    private function seedPoli(): void
    {
        foreach (self::POLI as $nama) {
            $poli = Poli::where('nama_poli', $nama)->first();

            if (! $poli) {
                Poli::create([
                    'nama_poli' => $nama,
                    'status' => true,
                ]);

                continue;
            }

            if (! $poli->status) {
                $poli->status = true;
                $poli->save();
            }
        }
    }

    private function seedSpesialisasi(): void
    {
        foreach (self::SPESIALISASI as $nama) {
            $spesialisasi = Spesialisasi::where('nama_spesialisasi', $nama)->first();

            if (! $spesialisasi) {
                $spesialisasi = $this->resolveAlias($nama);
            }

            if (! $spesialisasi) {
                Spesialisasi::create([
                    'kode_spesialisasi' => $this->kodeSpesialisasi($nama),
                    'nama_spesialisasi' => $nama,
                    'status' => true,
                ]);

                continue;
            }

            if (! $spesialisasi->status) {
                $spesialisasi->status = true;
                $spesialisasi->save();
            }
        }
    }

    private function resolveAlias(string $nama): ?Spesialisasi
    {
        foreach (self::ALIAS_SPESIALISASI[$nama] ?? [] as $alias) {
            $spesialisasi = Spesialisasi::where('nama_spesialisasi', $alias)->first();

            if (! $spesialisasi) {
                continue;
            }

            // Samakan kolom teks lama pada dokter yang memakai master ini.
            $dokterTerkait = Dokter::where('spesialisasi', $alias)
                ->where(function ($query) use ($spesialisasi) {
                    $query->where('spesialisasi_id', $spesialisasi->id)
                        ->orWhereNull('spesialisasi_id');
                });

            $spesialisasi->nama_spesialisasi = $nama;
            $spesialisasi->save();
            $dokterTerkait->update(['spesialisasi' => $nama]);

            return $spesialisasi;
        }

        return null;
    }

    private function kodeSpesialisasi(string $nama): string
    {
        $dasar = Str::upper(Str::slug($nama)) ?: 'SPESIALISASI';
        $kode = $dasar;
        $suffix = 2;

        while (Spesialisasi::where('kode_spesialisasi', $kode)->exists()) {
            $kode = $dasar.'-'.$suffix++;
        }

        return $kode;
    }
}
