@props([
    "buttonContent" => "Ajouter",
    "action" => "etudiants.store",
    "etudiant" => null,
    "method" => "POST",
    "options" => []
])

<form action="{{ $etudiant ? route($action, $etudiant->id) : route($action) }}" method="POST" class="mt-6 space-y-6 w-4/5 m-auto border-2 p-3 rounded-lg">
    @csrf
    @method($method)

    {{-- Nom --}}
    <div>
        <x-input-label for="nom" :value="__('Nom')" />
        <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full"
            :value="old('nom', $etudiant->nom ?? '')" required autofocus autocomplete="name" />
        <x-input-error class="mt-2" :messages="$errors->get('nom')" />
    </div>

    {{-- Prénom --}}
    <div>
        <x-input-label for="prenom" :value="__('Prénom')" />
        <x-text-input id="prenom" name="prenom" type="text" class="mt-1 block w-full"
            :value="old('prenom', $etudiant->prenom ??'')" required />
        <x-input-error class="mt-2" :messages="$errors->get('prenom')" />
    </div>

    {{-- Email --}}
    <div>
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full"
            :value="old('email', $etudiant->email ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('email')" />
    </div>

    {{-- Date de naissance --}}
    <div>
        <x-input-label for="date_naissance" :value="__('Date de naissance')" />
        <x-text-input id="date_naissance" name="date_naissance" type="date" class="mt-1 block w-full"
            :value="old('date_naissance', $etudiant->date_naissance ?? '')" required />
        <x-input-error class="mt-2" :messages="$errors->get('date_naissance')" />
    </div>

    {{-- Filière --}}
    <div>
        <x-input-label for="filiere" :value="__('Filière')" />
      
        <x-select name="filiere_id" :options="$options" placeholder="Choisir une filière"
            :value="old('filiere', $etudiant->filiere->id??'')" />
        <x-input-error class="mt-2" :messages="$errors->get('filiere')" />
    </div>

    {{-- Bouton --}}
    <x-primary-button class="mb-5">
        {{ $buttonContent }}
    </x-primary-button>
</form>
