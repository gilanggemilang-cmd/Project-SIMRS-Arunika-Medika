@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php
        $cardTones = [
            'blue' => [
                'border' => 'border-blue-200 dark:border-blue-500/30',
                'accent' => 'bg-gradient-to-r from-blue-500 via-blue-600 to-blue-700',
                'icon' => 'bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300',
            ],
            'green' => [
                'border' => 'border-emerald-200 dark:border-emerald-500/30',
                'accent' => 'bg-gradient-to-r from-emerald-500 via-emerald-600 to-emerald-700',
                'icon' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300',
            ],
            'orange' => [
                'border' => 'border-amber-200 dark:border-amber-500/30',
                'accent' => 'bg-gradient-to-r from-amber-400 via-amber-500 to-orange-600',
                'icon' => 'bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300',
            ],
            'purple' => [
                'border' => 'border-violet-200 dark:border-violet-500/30',
                'accent' => 'bg-gradient-to-r from-violet-500 via-violet-600 to-purple-700',
                'icon' => 'bg-violet-50 text-violet-700 dark:bg-violet-500/15 dark:text-violet-300',
            ],
        ];

        $cards = [
            ['label' => 'Total Pasien', 'value' => $totalPasien, 'note' => 'Pasien terdaftar', 'icon' => 'users', 'tone' => 'blue'],
            ['label' => 'Total Dokter', 'value' => $totalDokter, 'note' => 'Dokter terdaftar', 'icon' => 'stethoscope', 'tone' => 'green'],
            ['label' => 'Total Perawat', 'value' => $totalPerawat, 'note' => 'Perawat terdaftar', 'icon' => 'heart-pulse', 'tone' => 'purple'],
            ['label' => 'Kunjungan Hari Ini', 'value' => $kunjunganHariIni, 'note' => 'Kunjungan tercatat hari ini', 'icon' => 'calendar-check-2', 'tone' => 'orange'],
            ['label' => 'Okupansi Kamar', 'value' => $okupansiPersen.'%', 'note' => $tempatTidurTerisi.'/'.$totalTempatTidur.' tempat tidur terisi', 'icon' => 'bed-double', 'tone' => 'blue'],
            ['label' => 'Stok Obat Menipis', 'value' => $lowStockCount, 'note' => 'Jenis obat perlu diperhatikan', 'icon' => 'pill', 'tone' => 'orange'],
        ];
    @endphp

    {{-- Welcome banner --}}
    <section class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-blue-800 via-blue-900 to-indigo-950 p-6 text-white shadow-xl shadow-blue-950/20 sm:p-8">
        <div class="pointer-events-none absolute -right-16 -top-20 h-64 w-64 rounded-full bg-white/5"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-56 w-56 rounded-full bg-violet-500/10"></div>
        <div class="pointer-events-none absolute right-24 top-24 h-20 w-20 rounded-full border border-white/10"></div>

        <div class="relative flex flex-col gap-6 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-start gap-4">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/15 ring-1 ring-white/20">
                    <i data-lucide="hospital" class="h-6 w-6"></i>
                </span>
                <div>
                    <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-blue-200">
                        Ringkasan Rumah Sakit · {{ config('hospital.app_name') }}
                    </p>
                    <h1 class="mt-1 text-2xl font-semibold tracking-tight sm:text-3xl">
                        Selamat datang, {{ auth()->user()->name }}
                    </h1>
                    <p class="mt-2 text-sm text-blue-100">
                        {{ config('hospital.name') }} · {{ config('hospital.tagline') }} · {{ now()->translatedFormat('l, d F Y') }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1.5 text-xs font-medium ring-1 ring-white/15">
                    <i data-lucide="shield-check" class="h-3.5 w-3.5"></i>
                    {{ auth()->user()->getRoleNames()->first() ?? 'Pengguna' }}
                </span>
                <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1.5 text-xs text-blue-100 ring-1 ring-white/10">
                    <i data-lucide="activity" class="h-3.5 w-3.5"></i>
                    Akses dibatasi per role
                </span>
            </div>
        </div>
    </section>

    {{-- Colorful statistic cards --}}
    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-6">
        @foreach($cards as $card)
            @php $tone = $cardTones[$card['tone']]; @endphp
            <article class="group relative overflow-hidden rounded-2xl border bg-white p-5 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:shadow-lg dark:bg-slate-900 {{ $tone['border'] }}">
                <div class="absolute inset-x-0 top-0 h-1 {{ $tone['accent'] }}"></div>
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="text-[11px] font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            {{ $card['label'] }}
                        </p>
                        <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">
                            {{ $card['value'] }}
                        </p>
                        <p class="mt-1 truncate text-xs text-slate-500 dark:text-slate-400">
                            {{ $card['note'] }}
                        </p>
                    </div>
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl transition group-hover:scale-105 {{ $tone['icon'] }}">
                        <i data-lucide="{{ $card['icon'] }}" class="h-5 w-5"></i>
                    </span>
                </div>
            </article>
        @endforeach
    </div>

    {{-- Insights: pendapatan, okupansi, stok obat --}}
    <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
        <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-700 p-5 text-white shadow-sm">
            <div class="pointer-events-none absolute -right-10 -top-12 h-40 w-40 rounded-full bg-white/10"></div>
            <div class="relative flex items-start justify-between gap-3">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-emerald-100">Pendapatan bulan ini</p>
                    <p class="mt-3 text-3xl font-semibold tracking-tight">
                        Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                    </p>
                    <p class="mt-3 text-xs text-emerald-100">
                        Berdasarkan pembayaran yang tercatat pada bulan berjalan.
                    </p>
                </div>
                <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-white/15">
                    <i data-lucide="banknote" class="h-5 w-5"></i>
                </span>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Okupansi kamar</p>
                    <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ $okupansiPersen }}%</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                    <i data-lucide="bed-double" class="h-5 w-5"></i>
                </span>
            </div>
            <div class="mt-4 h-2 w-full overflow-hidden rounded-full bg-slate-100 dark:bg-slate-800">
                <div class="h-full rounded-full bg-gradient-to-r from-blue-500 via-blue-600 to-purple-600 transition-all duration-500"
                     style="width: {{ $okupansiPersen }}%"></div>
            </div>
            <div class="mt-4 grid grid-cols-3 gap-2 text-center">
                <div class="rounded-xl bg-slate-50 py-2 dark:bg-slate-800/60">
                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $tempatTidurTerisi }}</p>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-slate-400">Terisi</p>
                </div>
                <div class="rounded-xl bg-slate-50 py-2 dark:bg-slate-800/60">
                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $kamarTersedia }}</p>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-slate-400">Tersedia</p>
                </div>
                <div class="rounded-xl bg-slate-50 py-2 dark:bg-slate-800/60">
                    <p class="text-sm font-semibold text-slate-800 dark:text-white">{{ $totalKamar }}</p>
                    <p class="text-[10px] uppercase tracking-wide text-slate-500 dark:text-slate-400">Kamar</p>
                </div>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Ringkasan stok obat</p>
                    <p class="mt-2 text-3xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ $totalObat }}</p>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">Jenis obat terdaftar</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300">
                    <i data-lucide="pill" class="h-5 w-5"></i>
                </span>
            </div>

            <div class="mt-4 space-y-2">
                @forelse($obatMenipis as $obat)
                    <div class="flex items-center justify-between gap-3 rounded-lg bg-amber-50/70 px-3 py-2 dark:bg-amber-500/10">
                        <div class="min-w-0">
                            <p class="truncate text-xs font-medium text-slate-800 dark:text-slate-100">{{ $obat->nama_obat }}</p>
                            <p class="text-[10px] text-slate-500 dark:text-slate-400">{{ $obat->kode_obat }}</p>
                        </div>
                        <span class="shrink-0 text-xs font-semibold text-amber-700 dark:text-amber-300">
                            {{ $obat->stok }} {{ $obat->satuan }}
                        </span>
                    </div>
                @empty
                    <div class="flex items-center gap-2 rounded-lg bg-emerald-50/70 px-3 py-2 text-xs text-emerald-700 dark:bg-emerald-500/10 dark:text-emerald-300">
                        <i data-lucide="check-circle-2" class="h-4 w-4"></i>
                        Belum ada stok obat menipis.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Charts --}}
    <div class="mt-6 grid grid-cols-1 gap-4 xl:grid-cols-3">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900 xl:col-span-2">
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Statistik Kunjungan Pasien</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">7 hari terakhir</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-50 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                    <i data-lucide="chart-column" class="h-4 w-4"></i>
                </span>
            </div>
            <div class="h-72">
                <canvas id="chartKunjungan"
                        data-labels='@json($chartKunjunganLabels)'
                        data-values='@json($chartKunjunganData)'></canvas>
            </div>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900">
            <div class="mb-4 flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Pendapatan Rumah Sakit</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">6 bulan terakhir</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300">
                    <i data-lucide="chart-line" class="h-4 w-4"></i>
                </span>
            </div>
            <div class="h-72">
                <canvas id="chartPendapatan"
                        data-labels='@json($chartPendapatanLabels)'
                        data-values='@json($chartPendapatanData)'></canvas>
            </div>
        </div>
    </div>

    {{-- Antrean & aktivitas --}}
    <div class="mt-6 grid grid-cols-1 gap-4 xl:grid-cols-2">
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Informasi Antrean</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Kunjungan menunggu / diperiksa hari ini</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-orange-50 text-orange-700 dark:bg-orange-500/15 dark:text-orange-300">
                    <i data-lucide="ticket" class="h-4 w-4"></i>
                </span>
            </div>
            <div class="overflow-x-auto p-5">
                <table class="w-full text-left text-sm">
                    <thead class="text-xs uppercase text-slate-500 dark:text-slate-400">
                    <tr>
                        <th class="pb-2">No.</th>
                        <th class="pb-2">Pasien</th>
                        <th class="pb-2">Dokter</th>
                        <th class="pb-2">Status</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                    @forelse($antrean as $item)
                        <tr>
                            <td class="py-2.5 font-semibold text-blue-700 dark:text-blue-300">{{ $item->no_antrian }}</td>
                            <td class="py-2.5 text-slate-700 dark:text-slate-200">{{ $item->pasien?->nama_pasien ?? '-' }}</td>
                            <td class="py-2.5 text-slate-700 dark:text-slate-200">{{ $item->dokter?->nama_dokter ?? '-' }}</td>
                            <td class="py-2.5">
                                <span @class([
                                    'rounded-full px-2 py-0.5 text-xs',
                                    'bg-blue-100 text-blue-700 dark:bg-blue-500/15 dark:text-blue-300' => $item->status === 'diperiksa',
                                    'bg-amber-100 text-amber-700 dark:bg-amber-500/15 dark:text-amber-300' => $item->status !== 'diperiksa',
                                ])>
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-sm text-slate-400 dark:text-slate-500">Belum ada antrean hari ini.</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900">
            <div class="flex items-center justify-between gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900 dark:text-white">Aktivitas Terbaru</h2>
                    <p class="mt-0.5 text-xs text-slate-500 dark:text-slate-400">Kunjungan pasien terakhir</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-violet-50 text-violet-700 dark:bg-violet-500/15 dark:text-violet-300">
                    <i data-lucide="activity" class="h-4 w-4"></i>
                </span>
            </div>
            <div class="divide-y divide-slate-100 px-5 dark:divide-slate-800">
                @forelse($aktivitasTerbaru as $item)
                    <div class="flex items-center justify-between gap-3 py-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-violet-50 text-violet-700 dark:bg-violet-500/15 dark:text-violet-300">
                                <i data-lucide="user-round" class="h-4 w-4"></i>
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-medium text-slate-800 dark:text-slate-100">
                                    {{ $item->pasien?->nama_pasien ?? 'Pasien' }}
                                </p>
                                <p class="truncate text-xs text-slate-500 dark:text-slate-400">
                                    {{ $item->dokter?->nama_dokter ?? 'Dokter' }} · {{ $item->tanggal_kunjungan->format('d M Y') }}
                                </p>
                            </div>
                        </div>
                        <span class="shrink-0 rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600 dark:bg-slate-800 dark:text-slate-300">
                            {{ ucfirst($item->status) }}
                        </span>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-8 text-center">
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-slate-100 text-slate-400 dark:bg-slate-800">
                            <i data-lucide="activity" class="h-5 w-5"></i>
                        </span>
                        <p class="mt-3 text-sm text-slate-400 dark:text-slate-500">Belum ada aktivitas kunjungan.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
