 <x-page routeindex="filieres.index" routecreate="filieres.create" content="fileire" >
 <x-slot:main>
<x-filiere.form method="PUT" :filiere="$filiere" action="filieres.update" buttonContent="modifer"/>
 </x-slot:main>
</x-page>

