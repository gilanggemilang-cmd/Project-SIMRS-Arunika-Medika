@props([
    'label',
    'value',
    'type' => 'text',
    'full' => false,
])

<div @class(['sm:col-span-2' => $full])>
    <dt class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">{{ $label }}</dt>
    <dd class="mt-1 text-sm text-slate-800 dark:text-slate-100">
        @switch($type)
            @case('boolean')
                <span @class([
                    'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium',
                    'bg-emerald-50 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-300' => $value,
                    'bg-slate-100 text-slate-600 dark:bg-slate-800 dark:text-slate-400' => ! $value,
                ])>
                    {{ $value ? 'Aktif' : 'Nonaktif' }}
                </span>
                @break
            @case('date')
                {{ $value ? \Illuminate\Support\Carbon::parse($value)->format('d/m/Y') : '-' }}
                @break
            @case('currency')
                Rp {{ number_format((float) $value, 0, ',', '.') }}
                @break
            @case('roles')
                {{ $value && method_exists($value, 'pluck') ? $value->pluck('name')->join(', ') : '-' }}
                @break
            @default
                {{ $value ?? '-' }}
        @endswitch
    </dd>
</div>
