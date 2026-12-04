@props([
    'name',
    'label',
    'options' => [],
    'selected' => '',
    'placeholder' => '-- Pilih --',
    'required' => false,
    'multiple' => false,
    'help' => '',
])

@php
    $current = array_map('strval', (array) old($name, $selected));
@endphp

<div class="space-y-1.5">
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>
    <select id="{{ $name }}" name="{{ $multiple ? $name.'[]' : $name }}"
            @if($multiple) multiple size="5" @endif
            @if($required) required @endif
            {{ $attributes->merge([
                'class' => 'w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition focus:border-blue-500 focus:ring-4 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:focus:ring-blue-500/20',
            ]) }}>
        @unless($multiple)
            <option value="">{{ $placeholder }}</option>
        @endunless
        @foreach($options as $key => $optionLabel)
            <option value="{{ $key }}" @selected(in_array((string) $key, $current, true))>{{ $optionLabel }}</option>
        @endforeach
    </select>
    @error($name)
        <p class="text-xs font-medium text-red-600">{{ $message }}</p>
    @elseif($help)
        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $help }}</p>
    @enderror
</div>
