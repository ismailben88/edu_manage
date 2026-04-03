<x-page routeindex="etudiants.index" routecreate="etudiants.create" content="etudiant">
    <x-slot:main>
        <div class="mt-6 px-4">

            {{-- Header --}}
            <div class="flex items-center justify-between mb-6">
                <div class="flex items-center gap-3">
                    <h1 class="text-xl font-semibold text-gray-900 dark:text-white tracking-tight">
                        Gestion des <span class="text-indigo-600">etudiants</span>
                    </h1>
                    <span class="inline-flex items-center gap-1.5 bg-indigo-50 dark:bg-indigo-950 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-800 text-xs font-medium px-2.5 py-1 rounded-full">
                        {{ $etudiants->count() }} entrée{{ $etudiants->count() > 1 ? 's' : '' }}
                    </span>
                </div>
                <a href="{{ route('etudiants.create') }}"
                   class="inline-flex items-center gap-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium px-4 py-2 rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 16 16">
                        <line x1="8" y1="2" x2="8" y2="14"/><line x1="2" y1="8" x2="14" y2="8"/>
                    </svg>
                    Nouvelle etudiant
                </a>
            </div>

            {{-- Search --}}
            <div class="mb-4">
                <div class="relative max-w-xs">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 16 16">
                        <circle cx="6.5" cy="6.5" r="4.5"/><line x1="10" y1="10" x2="14" y2="14"/>
                    </svg>
                    <input
                        type="text"
                        id="search-filieres"
                        placeholder="Rechercher un etudiant..."
                        class="w-full pl-9 pr-4 py-2 text-sm border border-gray-200 dark:border-gray-700 rounded-lg bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition"
                    />
                </div>
            </div>

            {{-- Table Card --}}
            <div class="bg-white dark:bg-gray-900 border border-gray-100 dark:border-gray-800 rounded-2xl overflow-hidden">
                <table class="w-full" id="filieres-table">
                    <thead>
                        <tr class="bg-gray-50 dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider w-16">ID</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Nom</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Prenom</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Email</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Date Naissance</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Filiere</th>
                            <th class="px-5 py-3 text-left text-xs font-semibold text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50 dark:divide-gray-800">
                        @forelse($etudiants as $key=> $etudiant)

                            <tr class="hover:bg-indigo-50/40 dark:hover:bg-indigo-950/20 transition-colors duration-100 filiere-row"
                                data-nom="{{ strtolower($etudiant->nom) }}"
                                data-prenom="{{ strtolower($etudiant->prenom) }}">

                                {{-- ID --}}
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-gray-100 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 text-xs font-bold text-gray-500 dark:text-gray-400 font-mono">
                                        {{ str_pad($key +1 , 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                {{-- Nom --}}
                                <td class="px-5 py-4  max-w-xs">
                                    <span class="text-sm text-gray-500 dark:text-gray-400 truncate block">
                                        {{$etudiant->nom }}
                                    </span>
                                </td>

                                {{-- Description --}}
                                <td class="px-5 py-4 max-w-xs">
                                    <span class="text-sm text-gray-500 dark:text-gray-400 truncate block">
                                        {{ $etudiant->prenom }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 max-w-xs">
                                    <span class="text-sm text-gray-500 dark:text-gray-400 truncate block">
                                        {{ $etudiant->email }}
                                    </span>
                                </td>
                                <td class="px-5 py-4 max-w-xs">
                                    <span class="text-sm text-gray-500 dark:text-gray-400 truncate block">
                                        {{ $etudiant->date_naissance}}
                                    </span>
                                </td>
                                <td class="px-5 py-4 max-w-xs">
                                    <span class="text-sm text-gray-500 dark:text-gray-400 truncate block">
                                        {{ $etudiant->filiere->nom}}
                                    </span>
                                </td>

                                {{-- Actions --}}
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('etudiants.edit', $etudiant->id) }}"
                                           class="inline-flex items-center gap-1.5 text-xs font-medium text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-950 border border-indigo-200 dark:border-indigo-800 hover:bg-indigo-100 dark:hover:bg-indigo-900 px-3 py-1.5 rounded-md transition-colors duration-150">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 16 16">
                                                <path d="M11 2l3 3L5 14H2v-3L11 2z"/>
                                            </svg>
                                            Éditer
                                        </a>

                                        <form action="{{ route('etudiants.destroy', $etudiant->id) }}" method="POST" class="inline-block"
                                              onsubmit="return confirm('Supprimer cette filière ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 text-xs font-medium text-red-600 dark:text-red-400 bg-red-50 dark:bg-red-950 border border-red-200 dark:border-red-800 hover:bg-red-100 dark:hover:bg-red-900 px-3 py-1.5 rounded-md transition-colors duration-150">
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 16 16">
                                                    <polyline points="3,4 13,4"/>
                                                    <path d="M5 4V3h6v1M6 7v5M10 7v5"/>
                                                    <path d="M4 4l1 9h6l1-9"/>
                                                </svg>
                                                Supprimer
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-16 text-center">
                                    <div class="flex flex-col items-center gap-2 text-gray-400">
                                        <svg class="w-10 h-10 opacity-30" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="3"/>
                                            <line x1="3" y1="9" x2="21" y2="9"/>
                                            <line x1="9" y1="21" x2="9" y2="9"/>
                                        </svg>
                                        <p class="text-sm">Aucune etudiant trouvée.</p>
                                        <a href="{{ route('etudiants.create') }}" class="text-xs text-indigo-500 hover:underline mt-1">
                                            Créer la première etudiants →
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse

                        {{-- Empty search state (hidden by default) --}}
                        <tr id="empty-search-row" class="hidden">
                            <td colspan="4" class="px-5 py-12 text-center text-sm text-gray-400">
                                Aucune etudiantsne correspond à votre recherche.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Search Script --}}
        <script>
            document.getElementById('search-filieres').addEventListener('input', function () {
                const query = this.value.toLowerCase().trim();
                const rows = document.querySelectorAll('.filiere-row');
                let visible = 0;

                rows.forEach(row => {
                    const nom = row.dataset.nom || '';
                    const prenom = row.dataset.prenom || '';
                    const match = nom.includes(query) || prenom.includes(query);
                    row.style.display = match ? '' : 'none';
                    if (match) visible++;
                });

                document.getElementById('empty-search-row').classList.toggle('hidden', visible > 0);
            });
        </script>
    </x-slot:main>
</x-page>
