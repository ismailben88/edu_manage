@props([
    'name',
    'label' => null,
    'rows' => 4,
    'placeholder' => '',

])

<div class="mb-4">
    {{-- Textarea --}}
        <x-input-label for="nom" :value="__('description')" />
    <textarea
        id="{{ $name }}"
        name="{{ $name }}"
        rows="{{ $rows }}"
        placeholder="{{ $placeholder }}"

        {{ $attributes->merge([
           'class' => 'border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300
                        focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring focus:ring-indigo-500 dark:focus:ring-indigo-600
                        rounded-md shadow-sm w-full'
        ]) }}
    >{{ old($name, $slot) }}</textarea>

    {{-- Message d’erreur --}}
    @error($name)
        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
    @enderror
</div>
