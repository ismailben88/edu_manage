<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6 space-y-6">

            {{-- Titre --}}
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-medium text-white">
                    Tableau de <span class="text-indigo-400">bord</span>
                </h1>
                <span class="text-xs text-indigo-300 bg-indigo-950 border border-indigo-800 px-3 py-1 rounded-full">
                    Vue générale
                </span>
            </div>

            {{-- Cartes statistiques --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-5">
                    <div class="w-8 h-8 rounded-lg bg-indigo-950 flex items-center justify-center mb-3">
                        <svg class="w-4 h-4 text-indigo-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-medium text-white">{{ $totalEtudiants }}</div>
                    <div class="text-xs text-gray-500 mt-1">Total étudiants</div>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-5">
                    <div class="w-8 h-8 rounded-lg bg-green-950 flex items-center justify-center mb-3">
                        <svg class="w-4 h-4 text-green-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/>
                            <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-medium text-white">{{ $totalFilieres }}</div>
                    <div class="text-xs text-gray-500 mt-1">Filières actives</div>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-5">
                    <div class="w-8 h-8 rounded-lg bg-amber-950 flex items-center justify-center mb-3">
                        <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M12 20h9"/>
                            <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-medium text-white">
                        {{ number_format($avgNoteForfiliere->avg('notes_avg_note') ?? 0, 1) }}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">Moyenne générale / 20</div>
                </div>

                <div class="bg-gray-900 border border-gray-800 rounded-xl p-5">
                    <div class="w-8 h-8 rounded-lg bg-red-950 flex items-center justify-center mb-3">
                        <svg class="w-4 h-4 text-red-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="10"/>
                            <line x1="12" y1="8" x2="12" y2="12"/>
                            <line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                    </div>
                    <div class="text-3xl font-medium text-white">{{ $etudiantEchec->count() }}</div>
                    <div class="text-xs text-gray-500 mt-1">Étudiants en échec</div>
                </div>

            </div>

            {{-- Top 5 + Moyenne par filière --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">

                {{-- Top 5 --}}
                <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
                    <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-800">
                        <span class="w-2 h-2 rounded-full bg-indigo-400 inline-block"></span>
                        <span class="text-sm font-medium text-gray-300">Top 5 étudiants</span>
                    </div>
                    <table class="w-full">
                        <thead>
                            <tr class="border-b border-gray-800">
                                <th class="text-left text-xs text-gray-600 uppercase tracking-wider px-5 py-3">#</th>
                                <th class="text-left text-xs text-gray-600 uppercase tracking-wider px-5 py-3">Nom</th>
                                <th class="text-left text-xs text-gray-600 uppercase tracking-wider px-5 py-3">Filière</th>
                                <th class="text-left text-xs text-gray-600 uppercase tracking-wider px-5 py-3">Moyenne</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse ($topFiveEtudiant as $index => $top)
                                @php
                                    $avg = $top->notes_avg_note ?? 0;
                                    $pillClass = $avg >= 14
                                        ? 'bg-green-950 text-green-400'
                                        : ($avg >= 10 ? 'bg-amber-950 text-amber-400' : 'bg-red-950 text-red-400');
                                @endphp
                                <tr class="hover:bg-gray-800 transition-colors">
                                    <td class="px-5 py-3">
                                        <span class="w-6 h-6 rounded-md bg-indigo-950 text-indigo-300 text-xs font-medium flex items-center justify-center">
                                            {{ $index + 1 }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3 text-sm text-gray-300">{{ $top->nom }} {{ $top->prenom }}</td>
                                    <td class="px-5 py-3 text-sm text-gray-500">{{ $top->filiere->nom ?? '—' }}</td>
                                    <td class="px-5 py-3">
                                        <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $pillClass }}">
                                            {{ number_format($avg, 1) }}/20
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-6 text-center text-sm text-gray-600">
                                        Aucun étudiant trouvé
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Moyenne par filière --}}
                <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
                    <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-800">
                        <span class="w-2 h-2 rounded-full bg-green-400 inline-block"></span>
                        <span class="text-sm font-medium text-gray-300">Moyenne par filière</span>
                    </div>
                    <div class="divide-y divide-gray-800">
                        @forelse ($avgNoteForfiliere as $filiere)
                            @php
                                $moy = $filiere->notes_avg_note ?? 0;
                                $pct = ($moy / 20) * 100;
                                $barColor = $moy >= 14 ? 'bg-green-400' : ($moy >= 10 ? 'bg-amber-400' : 'bg-red-400');
                                $textColor = $moy >= 14 ? 'text-green-400' : ($moy >= 10 ? 'text-amber-400' : 'text-red-400');
                            @endphp
                            <div class="flex items-center gap-4 px-5 py-4 hover:bg-gray-800 transition-colors">
                                <span class="text-sm text-gray-300 w-28 shrink-0">{{ $filiere->nom }}</span>
                                <div class="flex-1 h-1.5 bg-gray-800 rounded-full overflow-hidden">
                                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $pct }}%"></div>
                                </div>
                                <span class="text-xs font-medium {{ $textColor }} w-10 text-right shrink-0">
                                    {{ number_format($moy, 1) }}
                                </span>
                            </div>
                        @empty
                            <p class="px-5 py-6 text-sm text-gray-600 text-center">Aucune filière trouvée</p>
                        @endforelse
                    </div>
                </div>

            </div>

            {{-- Étudiants en échec --}}
            <div class="bg-gray-900 border border-gray-800 rounded-xl overflow-hidden">
                <div class="flex items-center gap-2 px-5 py-4 border-b border-gray-800">
                    <span class="w-2 h-2 rounded-full bg-red-400 inline-block"></span>
                    <span class="text-sm font-medium text-gray-300">Étudiants en échec</span>
                    <span class="text-xs text-gray-600 ml-1">(moyenne &lt; 10)</span>
                </div>
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-gray-800">
                            <th class="text-left text-xs text-gray-600 uppercase tracking-wider px-5 py-3">Nom</th>
                            <th class="text-left text-xs text-gray-600 uppercase tracking-wider px-5 py-3">Prénom</th>
                            <th class="text-left text-xs text-gray-600 uppercase tracking-wider px-5 py-3">Email</th>
                            <th class="text-left text-xs text-gray-600 uppercase tracking-wider px-5 py-3">Filière</th>
                            <th class="text-left text-xs text-gray-600 uppercase tracking-wider px-5 py-3">Moyenne</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @forelse ($etudiantEchec as $etu)
                            <tr class="hover:bg-gray-800 transition-colors">
                                <td class="px-5 py-3 text-sm text-gray-300">{{ $etu->nom }}</td>
                                <td class="px-5 py-3 text-sm text-gray-300">{{ $etu->prenom }}</td>
                                <td class="px-5 py-3 text-sm text-gray-500">{{ $etu->email }}</td>
                                <td class="px-5 py-3 text-sm text-gray-500">{{ $etu->filiere->nom ?? '—' }}</td>
                                <td class="px-5 py-3">
                                    <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-red-950 text-red-400">
                                        {{ number_format($etu->notes_avg_note ?? 0, 1) }}/20
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-6 text-center text-sm text-green-400">
                                    Aucun étudiant en échec 🎉
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</x-app-layout>
