@props([
    'title',
    'description' => '',
    'route' => null,
    'label' => 'Tambah Data',
    'permission' => null,
])

<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-semibold tracking-tight text-slate-900 dark:text-white">{{ $title }}</h1>
        @if($description)
            <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $description }}</p>
        @endif
    </div>

    @if($route && (! $permission || Gate::allows($permission)))
        <a href="{{ route($route) }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-700 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-800">
            <i data-lucide="plus" class="h-4 w-4"></i>
            {{ $label }}
        </a>
    @endif
</div>
