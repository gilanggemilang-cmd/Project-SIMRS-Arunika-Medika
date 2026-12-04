@props([
    'columns',
    'rows',
    'route',
    'permission',
    'term' => request()->input('q', ''),
])

<x-search-form :action="route($route.'.index')" :term="$term" />

<div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition-colors dark:border-slate-800 dark:bg-slate-900">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
            <thead class="bg-slate-50 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:bg-slate-800/60 dark:text-slate-400">
                <tr>
                    <th class="whitespace-nowrap px-4 py-3">No</th>
                    @foreach($columns as $column)
                        <th class="whitespace-nowrap px-4 py-3">{{ $column['label'] }}</th>
                    @endforeach
                    <th class="whitespace-nowrap px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                @forelse($rows as $index => $row)
                    <tr class="transition hover:bg-slate-50/70 dark:hover:bg-slate-800/50">
                        <td class="whitespace-nowrap px-4 py-3 text-slate-500 dark:text-slate-400">
                            {{ ($rows instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator ? $rows->firstItem() : 1) + $index }}
                        </td>
                        @foreach($columns as $column)
                            @php
                                $value = data_get($row, $column['key']);
                                $type = $column['type'] ?? 'text';
                            @endphp
                            <td class="px-4 py-3 text-slate-700 dark:text-slate-200">
                                @switch($type)
                                    @case('badge')
                                        @php $badge = ($column['map'] ?? [])[$value] ?? $value; @endphp
                                        <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700 dark:bg-blue-500/15 dark:text-blue-300">
                                            {{ $badge ?? '-' }}
                                        </span>
                                        @break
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
                            </td>
                        @endforeach
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-end gap-1.5">
                                @can($permission.'.view')
                                    <a href="{{ route($route.'.show', $row) }}" title="Lihat detail"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-blue-50 hover:text-blue-700 dark:text-slate-400 dark:hover:bg-blue-500/15 dark:hover:text-blue-300">
                                        <i data-lucide="eye" class="h-4 w-4"></i>
                                        <span class="sr-only">Lihat</span>
                                    </a>
                                @endcan
                                @can($permission.'.edit')
                                    <a href="{{ route($route.'.edit', $row) }}" title="Ubah data"
                                       class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-amber-50 hover:text-amber-700 dark:text-slate-400 dark:hover:bg-amber-500/15 dark:hover:text-amber-300">
                                        <i data-lucide="pencil" class="h-4 w-4"></i>
                                        <span class="sr-only">Ubah</span>
                                    </a>
                                @endcan
                                @can($permission.'.delete')
                                    <form method="POST" action="{{ route($route.'.destroy', $row) }}"
                                          onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus data"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-500 transition hover:bg-red-50 hover:text-red-700 dark:text-slate-400 dark:hover:bg-red-500/15 dark:hover:text-red-300">
                                            <i data-lucide="trash-2" class="h-4 w-4"></i>
                                            <span class="sr-only">Hapus</span>
                                        </button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + 2 }}" class="px-4 py-10 text-center text-sm text-slate-500 dark:text-slate-400">
                            Belum ada data yang cocok.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($rows instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator && $rows->hasPages())
        <div class="border-t border-slate-100 px-4 py-3 dark:border-slate-800">
            {{ $rows->links() }}
        </div>
    @endif
</div>
