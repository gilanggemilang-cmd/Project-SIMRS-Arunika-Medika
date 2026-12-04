@props([
    'action',
    'term' => '',
    'placeholder' => 'Cari data...',
])

<form method="GET" action="{{ $action }}" class="mb-4 flex flex-col gap-2 sm:flex-row">
    <div class="relative flex-1">
        <i data-lucide="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400 dark:text-slate-500"></i>
        <input type="search" name="q" value="{{ $term }}" placeholder="{{ $placeholder }}"
               class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:ring-blue-500/20">
    </div>
    <div class="flex gap-2">
        <button type="submit"
                class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-slate-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-900 dark:bg-blue-700 dark:hover:bg-blue-600 sm:flex-none">
            <i data-lucide="search" class="h-4 w-4"></i>
            Cari
        </button>
        @if($term !== '')
            <a href="{{ $action }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-medium text-slate-600 transition hover:bg-slate-50 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-300 dark:hover:bg-slate-800">
                <i data-lucide="x" class="h-4 w-4"></i>
                Reset
            </a>
        @endif
    </div>
</form>
