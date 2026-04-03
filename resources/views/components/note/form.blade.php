 @props([
    "buttonContent"=>"Ajouter",
    "action"=>"notes.store",
     "note"=>null,
  "etudiants"=>[],
     "matieres"=>[],
     "semestres"=>["S1","S2","S3","S4","S5","S6"],
    "method"=>"POST",

 ])

<form action="{{ $note ? route($action, $note->id) : route($action) }}" method="POST" class="mt-6 space-y-6 w-3/5 m-auto border-2 p-3 rounded-lg">
    @csrf
    @method($method)
     {{-- etudiant --}}
    <div>
       <x-input-label for="etudiant" :value="__('etudiant')" />
       <x-select name="etudiant_id" :options="$etudiants" placeholder="Choisir un etudiant"
           :value="old('etudiant', $note->etudiant->id??'')" />

   </div>
   {{-- matiere --}}
    <div>
       <x-input-label for="matiere" :value="__('matiere')" />
       <x-select name="matiere_id" :options="$matieres" placeholder="Choisir une matiere"
           :value="old('matiere', $note->matiere->id??'')" />

   </div>
   {{-- note --}}
   <div>
       <x-input-label for="note" :value="__('Note')" />
       <x-text-input id="note" name="note" type="number" class="mt-1 block w-full"
       :value="old('note', $note->note ?? '')" required autofocus autocomplete="note" />
       <x-input-error class="mt-2" :messages="$errors->get('note')" />
    </div>
    {{-- sememstre - --}}
   <div>
       <x-input-label for="semestre" :value="__('Semestre')" />
       <select name="semestre" class=" 'mt-1 block  rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500 text-gray-700 dark:text-gray-300'"
       :value="old('semstre', $note->semestre??'')">
       <option value="">choisir semestre</option>
        @foreach ($semestres as $semstre)
               <option value="{{$semstre}}"
                @selected(old("semestre", $note->semestre??"") == $semstre) >
                {{ $semstre}}
            </option>
        @endforeach
        </select>
       <x-input-error class="mt-2" :messages="$errors->get('semestre')" />
   </div>



    <x-primary-button>
        {{$buttonContent}}
    </x-primary-button>
 </form>

