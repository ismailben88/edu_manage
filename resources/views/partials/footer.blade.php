<footer class="bg-gray-900 border-t border-gray-800 mt-12">
    <div class="max-w-7xl mx-auto px-6 py-10">

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

            {{-- Logo + description --}}
            <div class="space-y-4">
              <x-application-logo/>
                <p class="text-sm text-gray-500 leading-relaxed">
                    Système de gestion des étudiants. Gérez vos filières, matières et notes en toute simplicité.
                </p>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-green-400 animate-pulse"></span>
                    <span class="text-xs text-gray-500">Système opérationnel</span>
                </div>
            </div>

            {{-- Navigation --}}
            <div class="space-y-4">
                <h3 class="text-xs font-medium text-gray-400 uppercase tracking-wider">Navigation</h3>
                <ul class="space-y-2.5">
                    <li>
                        <a href="{{ route('dashboard') }}"
                           class="text-sm text-gray-500 hover:text-indigo-400 transition-colors flex items-center gap-2 group">
                            <svg class="w-3.5 h-3.5 text-gray-700 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/>
                                <rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
                            </svg>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('etudiants.index') }}"
                           class="text-sm text-gray-500 hover:text-indigo-400 transition-colors flex items-center gap-2 group">
                            <svg class="w-3.5 h-3.5 text-gray-700 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                            </svg>
                            Étudiants
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('filieres.index') }}"
                           class="text-sm text-gray-500 hover:text-indigo-400 transition-colors flex items-center gap-2 group">
                            <svg class="w-3.5 h-3.5 text-gray-700 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                            </svg>
                            Filières
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('matieres.index') }}"
                           class="text-sm text-gray-500 hover:text-indigo-400 transition-colors flex items-center gap-2 group">
                            <svg class="w-3.5 h-3.5 text-gray-700 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M12 20h9"/>
                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                            </svg>
                            Matières
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('notes.index') }}"
                           class="text-sm text-gray-500 hover:text-indigo-400 transition-colors flex items-center gap-2 group">
                            <svg class="w-3.5 h-3.5 text-gray-700 group-hover:text-indigo-400 transition-colors" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path d="M9 11l3 3L22 4"/>
                                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/>
                            </svg>
                            Notes
                        </a>
                    </li>
                </ul>
            </div>

            {{-- Stats rapides --}}
            <div class="space-y-4">
                <h3 class="text-xs font-medium text-gray-400 uppercase tracking-wider">Statistiques rapides</h3>
                <div class="space-y-3">

                    <div class="flex items-center justify-between bg-gray-800 rounded-lg px-4 py-3">
                        <span class="text-xs text-gray-500">Étudiants inscrits</span>
                        <span class="text-xs font-medium text-indigo-400">
                            {{ \App\Models\Etudiant::count() }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between bg-gray-800 rounded-lg px-4 py-3">
                        <span class="text-xs text-gray-500">Filières actives</span>
                        <span class="text-xs font-medium text-green-400">
                            {{ \App\Models\Filiere::count() }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between bg-gray-800 rounded-lg px-4 py-3">
                        <span class="text-xs text-gray-500">Matières</span>
                        <span class="text-xs font-medium text-amber-400">
                            {{ \App\Models\Matiere::count() }}
                        </span>
                    </div>

                    <div class="flex items-center justify-between bg-gray-800 rounded-lg px-4 py-3">
                        <span class="text-xs text-gray-500">Notes enregistrées</span>
                        <span class="text-xs font-medium text-purple-400">
                            {{ \App\Models\Note::count() }}
                        </span>
                    </div>

                </div>
            </div>

        </div>

        {{-- Séparateur --}}
        <div class="border-t border-gray-800 mt-10 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">

            <p class="text-xs text-gray-600">
                &copy; {{ date('Y') }} EduManage — Système de gestion des étudiants
            </p>

            <div class="flex items-center gap-4">
                <span class="text-xs text-gray-700">Laravel {{ app()->version() }}</span>
                <span class="w-1 h-1 rounded-full bg-gray-700"></span>
                <span class="text-xs text-gray-700">PHP {{ PHP_VERSION }}</span>
                <span class="w-1 h-1 rounded-full bg-gray-700"></span>
                <span class="text-xs text-gray-700">{{ date('d/m/Y') }}</span>
            </div>

        </div>

    </div>
</footer>
