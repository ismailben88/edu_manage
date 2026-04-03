
 <x-page routeindex="etudiants.store" routecreate="etudiants.create" content="etudiant" >
 <x-slot:main>
<x-etudiant.form method="PUT" :options="$filieres" :etudiant="$etudiant" action="etudiants.update" buttonContent="ajouter"/>
 </x-slot:main>
</x-page>

