@props([
    'name',
    'options' => [],
    'placeholder' => 'Choisir...',
    'value' => null,
])

<div>

    <select
        id="{{ $name }}"
        name="{{ $name }}"
        {{ $attributes->merge(['class' =>
            'mt-1 block  rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-gray-700 dark:text-gray-300'

        ]) }}
    >
        {{-- Placeholder --}}
        <option value="">{{ $placeholder }}</option>

        {{-- Options --}}
        @foreach($options as  $opt)
            <option value="{{ $opt->id }}"
                @selected(old($name, $value) == $opt->id) >
                {{ $opt->nom}}
            </option>
        @endforeach
    </select>

    {{-- Erreur validation --}}
    <x-input-error :messages="$errors->get($name)" class="mt-2 " />
</div>
