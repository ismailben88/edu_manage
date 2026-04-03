 <x-page routeindex="notes.index" routecreate="notes.create" content="note" >
 <x-slot:main>
<x-note.form method="PUT" :matieres="$matieres" :note="$note" :etudiants="$etudiants" action="notes.update" buttonContent="modifier"/>
 </x-slot:main>
</x-page>

