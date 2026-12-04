@props([
    'name',
    'label',
    'value' => '',
    'required' => false,
    'placeholder' => '',
    'rows' => 3,
])

<div class="space-y-1.5 sm:col-span-2">
    <label for="{{ $name }}" class="block text-sm font-medium text-slate-700 dark:text-slate-200">
        {{ $label }}
        @if($required)
            <span class="text-red-500">*</span>
        @endif
    </label>
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $rows }}" placeholder="{{ $placeholder }}"
              @if($required) required @endif
              {{ $attributes->merge([
                  'class' => 'w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-100 dark:border-slate-700 dark:bg-slate-900 dark:text-slate-100 dark:placeholder:text-slate-500 dark:focus:ring-blue-500/20',
              ]) }}>{{ old($name, $value) }}</textarea>
    @error($name)
        <p class="text-xs font-medium text-red-600">{{ $message }}</p>
    @enderror
</div>
