 <x-page routeindex="notes.index" routecreate="notes.create" content="note" >
 <x-slot:main>
<x-note.form method="POST" :matieres="$matieres" :etudiants="$etudiants" action="notes.store" buttonContent="ajouter"/>
 </x-slot:main>
</x-page>

