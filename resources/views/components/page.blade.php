@props([
    'routeindex' => 'etudiants.index',
    'routecreate' => 'etudiants.create',
    'content' => 'étudiant'
])

<x-app-layout>

    <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">

        {{-- Lien Liste --}}
        <x-nav-link :href="route($routeindex)" :active="request()->routeIs($routeindex)">
            {{ __("Liste " . $content."s") }}
        </x-nav-link>

        {{-- Lien Ajouter --}}
        <x-nav-link :href="route($routecreate)" :active="request()->routeIs($routecreate)">
            {{ __("Ajouter " . $content) }}
        </x-nav-link>

    </div>
       <x-flash-message />
    <section>
          {{$main}}
    </section>

</x-app-layout>
