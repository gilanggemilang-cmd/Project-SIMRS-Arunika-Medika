@props([
    'name',
    'label',
    'value' => '',
    'type' => 'text',
    'required' => false,
    'placeholder' => '',
    'help' => '',
])

<div class="space-y-1.5">
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}"
           value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}"
           @if($required) required @endif
           {{ $attributes->merge([
               'class' => 'w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:ring-blue-500/20',
           ]) }}>
    @error($name)
        <p class="text-xs font-medium text-red-600">{{ $message }}</p>
    @elseif($help)
        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $help }}</p>
    @enderror
</div>
