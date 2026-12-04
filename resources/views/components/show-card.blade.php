@props([
    'title',
    'backRoute',
    'editUrl' => null,
    'permission' => null,
])

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900">
    <div class="flex flex-col gap-3 border-b border-slate-100 px-5 py-4 dark:border-slate-800 sm:flex-row sm:items-center sm:justify-between">
        <h2 class="text-lg font-semibold text-slate-900 dark:text-white">{{ $title }}</h2>
        <div class="flex flex-wrap gap-2">
            @if($editUrl && $permission)
                @can($permission.'.edit')
                    <a href="{{ $editUrl }}"
                       class="inline-flex items-center gap-2 rounded-xl bg-amber-500 px-4 py-2 text-sm font-semibold text-white transition hover:bg-amber-600">
                        <i data-lucide="pencil" class="h-4 w-4"></i>
                        Ubah Data
                    </a>
                @endcan
            @endif
            <a href="{{ route($backRoute) }}"
               class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800">
                <i data-lucide="arrow-left" class="h-4 w-4"></i>
                Kembali
            </a>
        </div>
    </div>

    <div class="px-5 py-5">
        <dl class="grid gap-5 sm:grid-cols-2">
            {{ $slot }}
        </dl>
    </div>
</div>
