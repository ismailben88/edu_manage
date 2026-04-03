 @props([
    "buttonContent"=>"Ajouter",
    "action"=>"filieres.store",
    "filiere"=>[],
    "method"=>"POST",

 ])

<form action="{{ $filiere ? route($action, $filiere->id) : route($action) }}" method="POST" class="mt-6 space-y-6 w-3/5 m-auto border-2 p-3 rounded-lg">
    @csrf
    @method($method)

    {{-- Nom --}}
    <div>
        <x-input-label for="nom" :value="__('Nom')" />
        <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full"
            :value="old('nom', $filiere->nom ?? '')" required autofocus autocomplete="name" />
        <x-input-error class="mt-2" :messages="$errors->get('nom')" />
    </div>

    <x-texterea name="description">{{ old('description', $filiere->description ?? '') }}</x-texterea>

    <x-primary-button>
        {{$buttonContent}}
    </x-primary-button>
 </form>

