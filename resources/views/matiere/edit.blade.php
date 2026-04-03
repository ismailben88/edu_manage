 <x-page routeindex="matieres.index" routecreate="matieres.create" content="fileire" >
 <x-slot:main>
<x-matiere.form method="PUT" :filieres="$filieres" :matiere="$matiere" action="matieres.update" buttonContent="modifer"/>
 </x-slot:main>
</x-page>

