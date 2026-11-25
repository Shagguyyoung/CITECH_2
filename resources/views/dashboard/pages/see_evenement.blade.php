@extends('dashboard.layouts.dashboard')

@section('title', 'Gestion des Événements')

@section('content')
<div class="p-4 space-y-4 bg-gray-50 min-h-screen">

    {{-- HEADER AVEC GRADIENT --}}
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-xl shadow-lg p-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-3 md:space-y-0">
            <div>
                <h1 class="text-2xl font-bold text-white mb-1">Gestion des Événements</h1>
                <p class="text-white/90 text-sm">Gérer vos événements et leurs informations</p>
            </div>
            <button id="openModal" class="bg-white hover:bg-gray-100 text-[#b31c79] px-4 py-2 rounded-lg flex items-center space-x-2 transition-all hover:scale-[1.02] shadow font-semibold text-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                <span>Nouvel événement</span>
            </button>
        </div>
    </div>

    {{-- STATISTIQUES --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-[#b31c79]">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $totalEvenements }}</p>
                </div>
                <div class="bg-[#b31c79]/10 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-1">évènements au total</p>
        </div>

        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Ce mois</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $ceMois }}</p>
                </div>
                <div class="bg-green-500/10 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-1">évènements ce mois-ci</p>
        </div>

        <div class="bg-white rounded-lg shadow p-4 border-l-4 border-blue-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">À venir</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $aVenir }}</p>
                </div>
                <div class="bg-blue-500/10 p-2 rounded-lg">
                    <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <p class="text-xs text-gray-500 mt-1">évènements programmés</p>
        </div>
    </div>

    {{-- MESSAGES FLASH --}}
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-3 rounded-lg shadow-sm">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="text-sm font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 text-red-800 p-3 rounded-lg shadow-sm">
            <div class="flex items-center gap-2">
                <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span class="text-sm font-medium">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    {{-- BARRE DE RECHERCHE --}}
    <div class="bg-white rounded-lg shadow p-3">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Rechercher un événement par nom, lieu ou contact..."
                   class="w-full pl-9 pr-3 py-2 border-2 border-gray-200 rounded-lg focus:outline-none focus:border-[#b31c79] transition text-sm">
        </div>
    </div>

    {{-- CARTE PRINCIPALE --}}
    <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-[#b31c79]">

        {{-- VUE DESKTOP --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full divide-y divide-gray-200 text-sm" id="evenementsTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">#</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Événement</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Contact</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Date</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Lieu</th>
                        <th class="px-3 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Liens</th>
                        <th class="px-3 py-3 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($evenements as $index => $eve)
                    <tr class="hover:bg-gray-50 transition" data-id="{{ $eve->id }}">
                        <td class="px-3 py-2 text-gray-600 text-sm">{{ $evenements->firstItem() + $index }}</td>
                        <td class="px-3 py-2">
                            <div class="font-bold text-gray-800 text-sm">{{ $eve->nom_eve }}</div>
                            <div class="text-xs text-gray-500 mt-0.5">{{ Str::limit($eve->adresse, 30) }}</div>
                        </td>
                        <td class="px-3 py-2 text-gray-700 text-sm">{{ $eve->contact ?: '—' }}</td>
                        <td class="px-3 py-2">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-[#b31c79]/10 text-[#b31c79] border border-[#b31c79]/20">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                {{ \Carbon\Carbon::parse($eve->date)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="px-3 py-2 text-gray-700 text-sm">{{ $eve->lieu ?: '—' }}</td>
                        <td class="px-3 py-2">
                            <div class="flex gap-1 flex-wrap">
                                @if($eve->lien_1)
                                    <a href="{{ $eve->lien_1 }}"
                                       target="_blank"
                                       class="text-xs text-[#b31c79] hover:underline">
                                        Lien 1
                                    </a>
                                @endif
                                @if($eve->lien_2)
                                    @if($eve->lien_1) <span class="text-gray-300 text-xs">|</span> @endif
                                    <a href="{{ $eve->lien_2 }}"
                                       target="_blank"
                                       class="text-xs text-[#b31c79] hover:underline">
                                        Lien 2
                                    </a>
                                @endif
                                @if($eve->lien_3)
                                    @if($eve->lien_1 || $eve->lien_2) <span class="text-gray-300 text-xs">|</span> @endif
                                    <a href="{{ $eve->lien_3 }}"
                                       target="_blank"
                                       class="text-xs text-[#b31c79] hover:underline">
                                        Lien 3
                                    </a>
                                @endif
                                @if(!$eve->lien_1 && !$eve->lien_2 && !$eve->lien_3)
                                    <span class="text-xs text-gray-400">—</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-3 py-2">
                            <div class="flex items-center justify-center gap-1">
                                <a href="{{ route('Participants', $eve->id) }}"
                                   class="p-1.5 text-green-600 hover:bg-green-50 rounded transition"
                                   title="Voir les participants">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                    </svg>
                                </a>

                                <button onclick='openEditModal(@json($eve))' class="p-1.5 text-blue-600 hover:bg-blue-50 rounded transition" title="Modifier">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </button>

                                <button onclick="openDeleteModal({{ $eve->id }}, '{{ addslashes($eve->nom_eve) }}')" class="p-1.5 text-red-600 hover:bg-red-50 rounded transition" title="Supprimer">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <polyline points="3 6 5 6 21 6"/>
                                        <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                        <path d="M10 11v6"/><path d="M14 11v6"/>
                                        <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="px-4 py-10 text-center">
                            <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="18" rx="2"/>
                                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                            </svg>
                            <p class="text-lg font-bold text-gray-600 mb-1">Aucun événement trouvé</p>
                            <p class="text-sm text-gray-500">Cliquez sur "Nouvel événement" pour commencer</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- VUE MOBILE --}}
        <div class="md:hidden divide-y divide-gray-200" id="mobileEvenementsList">
            @forelse($evenements as $eve)
            <div class="p-3 hover:bg-gray-50 transition-colors" data-id="{{ $eve->id }}">
                <div class="flex justify-between items-start mb-2">
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-gray-800 mb-0.5">{{ $eve->nom_eve }}</div>
                        <div class="text-xs text-gray-600 mb-1">{{ $eve->adresse ?: 'Adresse non spécifiée' }}</div>
                        <div class="flex flex-wrap items-center gap-1 mb-1">
                            <span class="inline-flex items-center gap-1 px-1.5 py-0.5 text-xs font-semibold rounded-full bg-[#b31c79]/10 text-[#b31c79]">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                                    <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                                </svg>
                                {{ \Carbon\Carbon::parse($eve->date)->format('d M Y') }}
                            </span>
                            @if($eve->lieu)
                                <span class="text-xs bg-gray-100 px-1.5 py-0.5 rounded-full text-gray-600">{{ $eve->lieu }}</span>
                            @endif
                        </div>
                        @if($eve->contact)
                            <div class="text-xs text-gray-500">Contact: {{ $eve->contact }}</div>
                        @endif
                        <div class="flex gap-2 mt-1 flex-wrap">
                            @if($eve->lien_1)
                                <a href="{{ $eve->lien_1 }}" target="_blank" class="text-xs text-[#b31c79] hover:underline">Lien 1</a>
                            @endif
                            @if($eve->lien_2)
                                @if($eve->lien_1) <span class="text-gray-300 text-xs">|</span> @endif
                                <a href="{{ $eve->lien_2 }}" target="_blank" class="text-xs text-[#b31c79] hover:underline">Lien 2</a>
                            @endif
                            @if($eve->lien_3)
                                @if($eve->lien_1 || $eve->lien_2) <span class="text-gray-300 text-xs">|</span> @endif
                                <a href="{{ $eve->lien_3 }}" target="_blank" class="text-xs text-[#b31c79] hover:underline">Lien 3</a>
                            @endif
                        </div>
                    </div>
                    <div class="flex gap-1 ml-2">
                        <a href="{{ route('Participants', $eve->id) }}" class="p-1.5 text-green-600 hover:bg-green-50 rounded transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </a>
                        <button onclick='openEditModal(@json($eve))' class="p-1.5 text-blue-600 hover:bg-blue-50 rounded transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </button>
                        <button onclick="openDeleteModal({{ $eve->id }}, '{{ addslashes($eve->nom_eve) }}')" class="p-1.5 text-red-600 hover:bg-red-50 rounded transition">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <polyline points="3 6 5 6 21 6"/>
                                <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                                <path d="M10 11v6"/><path d="M14 11v6"/>
                                <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
            @empty
            <div class="p-6 text-center text-gray-500">
                <svg class="w-10 h-10 mx-auto mb-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                    <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                </svg>
                <p class="text-sm">Aucun événement disponible</p>
            </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if($evenements->hasPages())
        <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <span class="text-xs text-gray-700">
                    Affichage de <span class="font-semibold">{{ $evenements->firstItem() }}</span>
                    à <span class="font-semibold">{{ $evenements->lastItem() }}</span>
                    sur <span class="font-semibold">{{ $evenements->total() }}</span> événements
                </span>
                {{ $evenements->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

{{-- MODAL CRÉATION --}}
<div id="modalCreate" class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-3 hidden">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="bg-gradient-to-r from-[#b31c79] to-[#9c1863] px-5 py-3 flex justify-between items-center">
            <h2 class="text-lg font-bold text-white">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                </svg>
                Nouvel Événement
            </h2>
            <button class="closeModalBtn text-white hover:text-gray-200 text-2xl font-bold transition">&times;</button>
        </div>

        <div class="flex-1 overflow-y-auto p-5">
            <form method="POST" action="{{ route('evenements.store') }}" id="createForm">
                @csrf
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14"/>
                            </svg>
                            Nom de l'événement *
                        </label>
                        <input type="text" name="nom_eve" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" placeholder="ex: Conférence Tech 2025" required>
                    </div>

                    <div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">
        <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"/>
        </svg>
        Sous-titre
    </label>
    <input type="text" name="sous_titre" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" placeholder="ex: FINANCE • DATA SCIENCE • LOGISTIQUE">
</div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            </svg>
            Date *
        </label>
        <input type="date" name="date" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" required>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
            Heure *
        </label>
        <input type="time" name="heure" value="18:00" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" required>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">
            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
            Lieu
        </label>
        <input type="text" name="lieu" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" placeholder="ex: Abidjan">
    </div>
</div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            Contact
                        </label>
                        <input type="text" name="contact" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" placeholder="Nom ou email du contact">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">
                            <svg class="w-4 h-4 inline mr-1 text-[#b31c79]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            Adresse complète
                        </label>
                        <input type="text" name="adresse" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" placeholder="Adresse détaillée">
                    </div>
                </div>
            </form>
        </div>

        <div class="px-5 py-3 bg-gray-50 border-t flex justify-end gap-2">
            <button type="button" class="closeModalBtn px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition text-sm flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
                <span>Annuler</span>
            </button>
            <button type="submit" form="createForm" class="px-4 py-2 bg-[#b31c79] hover:bg-[#9c1863] text-white rounded-lg font-semibold transition text-sm flex items-center gap-1">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Créer</span>
            </button>
        </div>
    </div>
</div>

{{-- MODAL MODIFICATION --}}
<div id="modalEdit" class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-3 hidden">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="bg-gradient-to-r from-yellow-600 to-yellow-700 px-5 py-3 flex justify-between items-center">
            <h2 class="text-lg font-bold text-white">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                Modifier l'Événement
            </h2>
            <button class="closeModalBtn text-white hover:text-gray-200 text-2xl font-bold transition">&times;</button>
        </div>

        <div class="flex-1 overflow-y-auto p-5">
            <form method="POST" action="" id="editForm">
                @csrf
                @method('PUT')
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Nom *</label>
                        <input type="text" name="nom_eve" id="edit_nom_eve" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" required>
                    </div>

                    <div>
    <label class="block text-sm font-semibold text-gray-700 mb-1">Sous-titre</label>
    <input type="text" name="sous_titre" id="edit_sous_titre" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" placeholder="ex: FINANCE • DATA SCIENCE • LOGISTIQUE">
</div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Date *</label>
        <input type="date" name="date" id="edit_date" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" required>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Heure *</label>
        <input type="time" name="heure" id="edit_heure" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" required>
    </div>
    <div>
        <label class="block text-sm font-semibold text-gray-700 mb-1">Lieu</label>
        <input type="text" name="lieu" id="edit_lieu" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm">
    </div>
</div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Contact</label>
                        <input type="text" name="contact" id="edit_contact" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Adresse</label>
                        <input type="text" name="adresse" id="edit_adresse" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Lien 1</label>
                            <input type="url" name="lien_1" id="edit_lien_1" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" placeholder="https://">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Lien 2</label>
                            <input type="url" name="lien_2" id="edit_lien_2" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" placeholder="https://">
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-1">Lien 3</label>
                            <input type="url" name="lien_3" id="edit_lien_3" class="w-full border-2 border-gray-300 rounded-lg p-2 focus:outline-none focus:border-[#b31c79] text-sm" placeholder="https://">
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="px-5 py-3 bg-gray-50 border-t flex justify-end gap-2">
            <button type="button" class="closeModalBtn px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition text-sm">Annuler</button>
            <button type="submit" form="editForm" class="px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg font-semibold transition text-sm">
                Enregistrer
            </button>
        </div>
    </div>
</div>

{{-- MODAL SUPPRESSION --}}
<div id="modalDelete" class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-3 hidden">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-red-700 px-5 py-3">
            <h2 class="text-lg font-bold text-white">Confirmer la suppression</h2>
        </div>

        <div class="p-5 text-center">
            <div class="w-16 h-16 mx-auto mb-3 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    <path d="M10 11v6"/><path d="M14 11v6"/>
                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-1">Êtes-vous sûr ?</h3>
            <p class="text-sm text-gray-600 mb-2">Vous allez supprimer :</p>
            <p class="text-base font-semibold text-[#b31c79] mb-3" id="deleteEventName"></p>
            <p class="text-xs text-gray-500">Cette action est irréversible.</p>
        </div>

        <form id="deleteForm" action="" method="POST" class="px-5 pb-5">
            @csrf
            @method('DELETE')
            <div class="flex gap-2">
                <button type="button" class="closeModalBtn flex-1 px-3 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition text-sm">
                    Annuler
                </button>
                <button type="submit" class="flex-1 px-3 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition text-sm">
                    Supprimer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    // Gestion des modals
    const modals = {
        create: document.getElementById('modalCreate'),
        edit: document.getElementById('modalEdit'),
        delete: document.getElementById('modalDelete')
    };

    const openModalBtn = document.getElementById('openModal');
    const closeButtons = document.querySelectorAll('.closeModalBtn');

    // Ouvrir modal création
    openModalBtn?.addEventListener('click', () => {
        modals.create.classList.remove('hidden');
    });

    // Fermer les modals
    closeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            Object.values(modals).forEach(modal => modal.classList.add('hidden'));
        });
    });

    // Fermer en cliquant sur le fond
    Object.values(modals).forEach(modal => {
        modal.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.add('hidden');
        });
    });

    // Fermer avec Échap
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            Object.values(modals).forEach(modal => modal.classList.add('hidden'));
        }
    });
});

// Fonctions globales pour les modals
function openEditModal(eve) {
    document.getElementById('edit_nom_eve').value = eve.nom_eve || '';
    document.getElementById('edit_sous_titre').value = eve.sous_titre || '';
    document.getElementById('edit_contact').value = eve.contact || '';
    document.getElementById('edit_lieu').value = eve.lieu || '';
    document.getElementById('edit_adresse').value = eve.adresse || '';
    document.getElementById('edit_lien_1').value = eve.lien_1 || '';
    document.getElementById('edit_lien_2').value = eve.lien_2 || '';
    document.getElementById('edit_lien_3').value = eve.lien_3 || '';
    document.getElementById('edit_date').value = eve.date ? eve.date.substring(0, 10) : '';
    document.getElementById('edit_heure').value = eve.heure ? eve.heure.substring(0, 5) : '18:00';
    document.getElementById('editForm').action = '/admin/evenements/' + eve.id;
    document.getElementById('modalEdit').classList.remove('hidden');
}

function openDeleteModal(id, name) {
    document.getElementById('deleteEventName').textContent = '"' + name + '"';
    document.getElementById('deleteForm').action = '/admin/evenements/' + id;
    document.getElementById('modalDelete').classList.remove('hidden');
}

// Filtre de recherche
function filterTable() {
    const query = document.getElementById('searchInput').value.toLowerCase();

    // Desktop
    document.querySelectorAll('#evenementsTable tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });

    // Mobile
    document.querySelectorAll('#mobileEvenementsList > div').forEach(card => {
        const text = card.textContent.toLowerCase();
        card.style.display = text.includes(query) ? '' : 'none';
    });
}

// Auto-dismiss flash
setTimeout(() => {
    document.querySelectorAll('.border-l-4').forEach(el => {
        el.style.transition = 'opacity 0.5s';
        el.style.opacity = '0';
        setTimeout(() => el.remove(), 500);
    });
}, 4000);
</script>

<style>
    /* Style pour la pagination Laravel */
    .pagination {
        display: flex;
        gap: 0.25rem;
        align-items: center;
    }
    .pagination li {
        display: inline-block;
    }
    .pagination li a, .pagination li span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 1.8rem;
        height: 1.8rem;
        padding: 0 0.4rem;
        border-radius: 0.375rem;
        font-size: 0.75rem;
        color: #4b5563;
        text-decoration: none;
        transition: all 0.2s;
    }
    .pagination li a:hover {
        background-color: #f3f4f6;
        color: #b31c79;
    }
    .pagination li.active span {
        background-color: #b31c79;
        color: white;
    }
    .pagination li.disabled span {
        color: #9ca3af;
        cursor: not-allowed;
    }
</style>
@endsection