<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="description" content="Masuk ke SIMRS Arunika Medika, Rumah Sakit Arunika Medika.">
    <title>Masuk | SIMRS Arunika Medika</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-white text-[#1E293B] antialiased">
@php
    $inputClass = 'block w-full rounded-lg border border-[#E2E8F0] bg-white px-4 py-2.5 text-sm text-[#1E293B] placeholder:text-[#64748B] outline-none focus:border-[#2563EB] focus:ring-2 focus:ring-[#2563EB]/20';
@endphp
<div class="flex min-h-screen">
    <aside class="hidden w-1/2 flex-col overflow-hidden bg-[#17365C] px-10 py-10 text-white lg:flex xl:px-14">
        <div class="flex items-center gap-3">
            <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-white/20 bg-white/10">
                <i data-lucide="hospital" class="h-6 w-6"></i>
            </span>
            <div class="min-w-0">
                <p class="truncate text-lg font-semibold tracking-wide">RSAM</p>
                <p class="truncate text-xs text-white/70">Rumah Sakit Arunika Medika</p>
            </div>
        </div>

        <div class="my-auto w-full max-w-lg py-10">
            <p class="text-[11px] font-semibold uppercase tracking-[0.25em] text-white/60">SIMRS</p>
            <h1 class="mt-3 text-3xl font-semibold leading-snug xl:text-4xl">Rumah Sakit Arunika Medika</h1>
            <p class="mt-3 text-sm leading-relaxed text-white/80">Melayani dengan Profesional, Mengutamakan Kesehatan.</p>

            <div class="mt-8 overflow-hidden rounded-lg border border-white/15 bg-white/5">
                <img src="{{ asset('images/hospital-interior.jpg') }}"
                     alt="Interior Rumah Sakit Arunika Medika"
                     class="h-64 w-full object-cover xl:h-80">
            </div>
        </div>

        <p class="text-xs text-white/60">© {{ date('Y') }} Rumah Sakit Arunika Medika. Seluruh hak dilindungi.</p>
    </aside>

    <main class="flex w-full items-center justify-center bg-[#F8FAFC] px-5 py-10 sm:px-10 lg:w-1/2">
        <div class="w-full max-w-md">
            <div class="mb-8 flex items-center gap-3 lg:hidden">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#17365C] text-white">
                    <i data-lucide="hospital" class="h-5 w-5"></i>
                </span>
                <div class="min-w-0">
                    <p class="truncate text-base font-semibold text-[#1E293B]">RSAM</p>
                    <p class="truncate text-xs text-[#64748B]">SIMRS Arunika Medika</p>
                </div>
            </div>

            <h2 class="text-2xl font-semibold text-[#1E293B]">Masuk ke SIMRS</h2>
            <p class="mt-2 text-sm text-[#64748B]">
                Gunakan akun petugas yang telah diberikan administrator untuk mengakses sistem.
            </p>

            @if ($errors->any())
                <div class="mt-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="mt-8 space-y-5">
                @csrf

                <div>
                    <label for="email" class="mb-1.5 block text-sm font-medium text-[#1E293B]">Email</label>
                    <input id="email" name="email" type="email" autocomplete="username" required
                           value="{{ old('email') }}"
                           class="{{ $inputClass }}"
                           placeholder="nama@simrs.test">
                </div>

                <div x-data="{ showPassword: false }">
                    <label for="password" class="mb-1.5 block text-sm font-medium text-[#1E293B]">Password</label>
                    <div class="relative">
                        <input id="password" name="password" :type="showPassword ? 'text' : 'password'" autocomplete="current-password" required
                               class="{{ $inputClass }} pr-11"
                               placeholder="Masukkan password">
                        <button type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                                class="absolute inset-y-0 right-0 flex w-11 items-center justify-center text-[#64748B] hover:text-[#2563EB]">
                            <span x-show="!showPassword"><i data-lucide="eye" class="h-4 w-4"></i></span>
                            <span x-show="showPassword"><i data-lucide="eye-off" class="h-4 w-4"></i></span>
                        </button>
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm text-[#64748B]">
                    <input type="checkbox" name="remember" value="1"
                           class="rounded border-[#E2E8F0] text-[#2563EB] focus:ring-[#2563EB]">
                    Ingat Saya
                </label>

                <button type="submit"
                        class="flex w-full items-center justify-center rounded-lg bg-[#2563EB] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#1D4ED8] focus:outline-none focus:ring-2 focus:ring-[#2563EB]/30">
                    Masuk
                </button>
            </form>

            <p class="mt-8 text-xs text-[#64748B]">Hanya untuk petugas Rumah Sakit Arunika Medika.</p>
        </div>
    </main>
</div>
</body>
</html>
