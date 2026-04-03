 <x-page routeindex="matieres.index" routecreate="matieres.create" content="matiere" >
 <x-slot:main>
<x-matiere.form method="POST" :filieres="$filieres" action="matieres.store" buttonContent="ajouter"/>
 </x-slot:main>
</x-page>

