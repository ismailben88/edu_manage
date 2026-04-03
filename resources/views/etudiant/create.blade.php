 <x-page routeindex="etudiants.store" routecreate="etudiants.create" content="etudiant" >
 <x-slot:main>
<x-etudiant.form method="POST" :options="$filieres" action="etudiants.store" buttonContent="ajouter"/>
 </x-slot:main>
</x-page>

