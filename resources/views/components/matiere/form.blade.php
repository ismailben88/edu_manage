 @props([
    "buttonContent"=>"Ajouter",
    "action"=>"matieres.store",
  "filieres"=>[],
     "matiere"=>null,
    "method"=>"POST",

 ])

<form action="{{ $matiere ? route($action, $matiere->id) : route($action) }}" method="POST" class="mt-6 space-y-6 w-3/5 m-auto border-2 p-3 rounded-lg">
    @csrf
    @method($method)

    {{-- Nom --}}
    <div>
        <x-input-label for="nom" :value="__('Nom')" />
        <x-text-input id="nom" name="nom" type="text" class="mt-1 block w-full"
            :value="old('nom', $matiere->nom ?? '')" required autofocus autocomplete="name" />
        <x-input-error class="mt-2" :messages="$errors->get('nom')" />
    </div>
     <div>
        <x-input-label for="filiere" :value="__('Filière')" />
        <x-select name="filiere_id" :options="$filieres" placeholder="Choisir une filière"
            :value="old('filiere', $matiere->filiere->id??'')" />
        <x-input-error class="mt-2" :messages="$errors->get('filiere')" />
    </div>



    <x-primary-button>
        {{$buttonContent}}
    </x-primary-button>
 </form>

