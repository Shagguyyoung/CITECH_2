@extends('dashboard.layouts.dashboard')

@section('title', 'Participants - ' . $evenement->nom_eve)

@section('content')
<div class="p-6 space-y-6 bg-gray-50 min-h-screen">

    {{-- HEADER AVEC GRADIENT --}}
    <div class="bg-gradient-to-r from-green-600 via-green-700 to-green-800 rounded-2xl shadow-2xl p-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between space-y-4 md:space-y-0">
            <div>
                <div class="flex items-center gap-2 text-white/80 mb-2">
                    <a href="{{ route('evenements.index') }}" class="hover:text-white transition">
                        <svg class="w-5 h-5 inline" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Événements
                    </a>
                    <span class="text-white/60">/</span>
                    <span class="text-white font-semibold">{{ $evenement->nom_eve }}</span>
                </div>
                <h1 class="text-3xl font-bold text-white mb-2">Gestion des Participants</h1>
                <p class="text-white/90">{{ $participants->total() }} inscrits pour cet événement</p>
            </div>

            {{-- BARRE D'ACTIONS --}}
            <div class="flex flex-col gap-2">
                {{-- Liens d'inscription --}}
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('inscription_evenement1', $evenement->id) }}" target="_blank"
                       class="bg-white hover:bg-gray-100 text-green-700 px-3 py-2 rounded-lg flex items-center gap-1.5 transition-all hover:scale-[1.02] shadow font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Lien 1</span>
                    </a>
                    <a href="{{ route('inscription_evenement2', $evenement->id) }}" target="_blank"
                       class="bg-white hover:bg-gray-100 text-green-700 px-3 py-2 rounded-lg flex items-center gap-1.5 transition-all hover:scale-[1.02] shadow font-medium text-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        <span>Lien 2</span>
                    </a>
                </div>

                {{-- BOUTONS D'EXPORTATION (compacts) --}}
                <div class="flex justify-end gap-2">
                    <button onclick="exportPDF()" title="Exporter en PDF"
                            class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition-all hover:scale-[1.02] shadow font-medium text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <span>PDF</span>
                    </button>
                    <button onclick="exportExcel()" title="Exporter en Excel"
                            class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg flex items-center gap-1.5 transition-all hover:scale-[1.02] shadow font-medium text-xs">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                        </svg>
                        <span>Excel</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- STATISTIQUES RAPIDES --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 uppercase tracking-wider">Total</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $participants->total() }}</p>
                </div>
                <div class="bg-green-500/10 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4 border-blue-500 md:col-span-3">
            <div class="flex items-center gap-4">
                <div class="bg-blue-500/10 p-3 rounded-lg">
                    <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
                        <line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Date de l'événement</p>
                    <p class="text-xl font-bold text-gray-800">{{ $evenement->date->format('d F Y') }}</p>
                </div>
                @if($evenement->lieu)
                <div class="ml-8">
                    <p class="text-sm text-gray-600">Lieu</p>
                    <p class="text-xl font-bold text-gray-800">{{ $evenement->lieu }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- MESSAGES FLASH --}}
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 rounded-xl shadow-md">
            <div class="flex items-center gap-3">
                <svg class="w-6 h-6 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span class="font-medium">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    {{-- BARRE DE RECHERCHE --}}
    <div class="bg-white rounded-xl shadow-lg p-4">
        <div class="relative">
            <svg class="absolute left-3 top-1/2 transform -translate-y-1/2 w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
            </svg>
            <input type="text" id="searchInput" onkeyup="filterTable()"
                   placeholder="Rechercher un participant par nom, prénom ou email..."
                   class="w-full pl-10 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:outline-none focus:border-green-500 transition">
        </div>
    </div>

    {{-- TABLEAU DES PARTICIPANTS --}}
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden border-t-4 border-green-500">

        {{-- VUE DESKTOP --}}
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full divide-y divide-gray-200 text-sm" id="participantsTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">#</th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nom</th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Prénom</th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Pays</th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Email</th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Téléphone</th>
                        <th class="px-4 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Date d'inscription</th>
                        <th class="px-4 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200" id="participantsBody">
                    @forelse($participants as $index => $participant)
                    <tr class="hover:bg-gray-50 transition" data-id="{{ $participant->id }}">
                        <td class="px-4 py-3 text-gray-600">{{ $participants->firstItem() + $index }}</td>
                        <td class="px-4 py-3 font-medium text-gray-800">{{ $participant->nom }}</td>
                        <td class="px-4 py-3">{{ $participant->prenom }}</td>
                        <td class="px-4 py-3">{{ $participant->pays ?: '—' }}</td>
                        <td class="px-4 py-3">{{ $participant->email }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-flex items-center gap-1 px-3 py-1 text-xs font-semibold rounded-full bg-blue-50 text-blue-700">
                                {{ $participant->indicatif_pays }} {{ $participant->telephone }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $participant->created_at->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center justify-center gap-2">
                                <button onclick='openEditParticipantModal(@json($participant))'
                                        class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition"
                                        title="Modifier">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                        <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                                    </svg>
                                </button>
                                <button onclick="openDeleteParticipantModal({{ $participant->id }}, '{{ addslashes($participant->nom) }} {{ addslashes($participant->prenom) }}')"
                                        class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition"
                                        title="Supprimer">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                        <td colspan="8" class="px-6 py-16 text-center">
                            <svg class="w-20 h-20 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                            <p class="text-xl font-bold text-gray-600 mb-2">Aucun participant</p>
                            <p class="text-sm text-gray-500">Les inscrits apparaîtront ici</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- VUE MOBILE --}}
        <div class="md:hidden divide-y divide-gray-200" id="mobileParticipantsList">
            @forelse($participants as $participant)
            <div class="p-4 hover:bg-gray-50 transition-colors">
                <div class="flex justify-between items-start mb-3">
                    <div class="flex-1">
                        <div class="text-sm font-semibold text-gray-800 mb-1">
                            {{ $participant->nom }} {{ $participant->prenom }}
                        </div>
                        <div class="text-xs text-gray-600 mb-2">{{ $participant->email }}</div>
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="inline-flex items-center gap-1 px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-50 text-blue-700">
                                {{ $participant->indicatif_pays }} {{ $participant->telephone }}
                            </span>
                            @if($participant->pays)
                                <span class="text-xs bg-gray-100 px-2 py-0.5 rounded-full text-gray-600">{{ $participant->pays }}</span>
                            @endif
                        </div>
                        <div class="text-xs text-gray-500 mt-2">
                            Inscrit le {{ $participant->created_at->format('d/m/Y') }}
                        </div>
                    </div>
                    <div class="flex gap-1 ml-3">
                        <button onclick='openEditParticipantModal(@json($participant))'
                                class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                            </svg>
                        </button>
                        <button onclick="openDeleteParticipantModal({{ $participant->id }}, '{{ addslashes($participant->nom) }} {{ addslashes($participant->prenom) }}')"
                                class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div class="p-8 text-center text-gray-500">
                <svg class="w-12 h-12 mx-auto mb-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <p class="text-sm">Aucun participant pour cet événement</p>
            </div>
            @endforelse
        </div>

        {{-- PAGINATION --}}
        @if($participants->hasPages())
        <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
            <div class="flex items-center justify-between">
                <span class="text-sm text-gray-700">
                    Affichage de <span class="font-semibold">{{ $participants->firstItem() }}</span>
                    à <span class="font-semibold">{{ $participants->lastItem() }}</span>
                    sur <span class="font-semibold">{{ $participants->total() }}</span> participants
                </span>
                {{ $participants->links() }}
            </div>
        </div>
        @endif
    </div>
</div>

{{-- MODAL MODIFICATION PARTICIPANT --}}
<div id="modalEditParticipant" class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-hidden flex flex-col">
        <div class="bg-gradient-to-r from-yellow-600 to-yellow-700 px-6 py-4 flex justify-between items-center">
            <h2 class="text-xl font-bold text-white">
                <svg class="w-6 h-6 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/>
                    <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/>
                </svg>
                Modifier le Participant
            </h2>
            <button class="closeParticipantModalBtn text-white hover:text-gray-200 text-2xl font-bold transition">&times;</button>
        </div>

        <div class="flex-1 overflow-y-auto p-6">
            <form method="POST" action="" id="editParticipantForm">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Nom *</label>
                            <input type="text" name="nom" id="edit_nom"
                                   class="w-full border-2 border-gray-300 rounded-lg p-2.5 focus:outline-none focus:border-yellow-600" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Prénom *</label>
                            <input type="text" name="prenom" id="edit_prenom"
                                   class="w-full border-2 border-gray-300 rounded-lg p-2.5 focus:outline-none focus:border-yellow-600" required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Pays</label>
                        <select name="pays" id="edit_pays"
                                class="w-full border-2 border-gray-300 rounded-lg p-2.5 focus:outline-none focus:border-yellow-600">
                            <option value="">Sélectionner un pays</option>
                            <option value="Côte d'Ivoire">Côte d'Ivoire</option>
                            <option value="Sénégal">Sénégal</option>
                            <option value="France">France</option>
                            <option value="Canada">Canada</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2">Email *</label>
                        <input type="email" name="email" id="edit_email"
                               class="w-full border-2 border-gray-300 rounded-lg p-2.5 focus:outline-none focus:border-yellow-600" required>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Indicatif *</label>
                            <input type="text" name="indicatif_pays" id="edit_indicatif"
                                   class="w-full border-2 border-gray-300 rounded-lg p-2.5 focus:outline-none focus:border-yellow-600"
                                   placeholder="+225" required>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">Téléphone *</label>
                            <input type="text" name="telephone" id="edit_telephone"
                                   class="w-full border-2 border-gray-300 rounded-lg p-2.5 focus:outline-none focus:border-yellow-600"
                                   placeholder="00-00-00-00" required>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <div class="px-6 py-4 bg-gray-50 border-t flex justify-end gap-3">
            <button type="button" class="closeParticipantModalBtn px-5 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition">
                Annuler
            </button>
            <button type="submit" form="editParticipantForm" class="px-5 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg font-semibold transition">
                Enregistrer
            </button>
        </div>
    </div>
</div>

{{-- MODAL SUPPRESSION PARTICIPANT --}}
<div id="modalDeleteParticipant" class="fixed inset-0 bg-black bg-opacity-60 z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md overflow-hidden">
        <div class="bg-gradient-to-r from-red-600 to-red-700 px-6 py-4">
            <h2 class="text-xl font-bold text-white">Confirmer la suppression</h2>
        </div>

        <div class="p-6 text-center">
            <div class="w-20 h-20 mx-auto mb-4 bg-red-100 rounded-full flex items-center justify-center">
                <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <polyline points="3 6 5 6 21 6"/>
                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/>
                    <path d="M10 11v6"/><path d="M14 11v6"/>
                    <path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                </svg>
            </div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Êtes-vous sûr ?</h3>
            <p class="text-sm text-gray-600 mb-2">Vous allez supprimer le participant :</p>
            <p class="text-lg font-semibold text-red-600 mb-4" id="deleteParticipantName"></p>
            <p class="text-sm text-gray-500">Cette action est irréversible.</p>
        </div>

        <form id="deleteParticipantForm" action="" method="POST" class="px-6 pb-6">
            @csrf
            @method('DELETE')
            <div class="flex gap-3">
                <button type="button" class="closeDeleteParticipantModalBtn flex-1 px-4 py-2 bg-gray-500 hover:bg-gray-600 text-white rounded-lg font-semibold transition">
                    Annuler
                </button>
                <button type="submit" class="flex-1 px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg font-semibold transition">
                    Supprimer
                </button>
            </div>
        </form>
    </div>
</div>

<script>
// Fonctions d'exportation en JavaScript
function getParticipantsData() {
    const participants = [];
    const rows = document.querySelectorAll('#participantsTable tbody tr');

    rows.forEach(row => {
        const cells = row.querySelectorAll('td');
        if (cells.length > 0) {
            participants.push({
                nom: cells[1]?.textContent.trim() || '',
                prenom: cells[2]?.textContent.trim() || '',
                pays: cells[3]?.textContent.trim() || '—',
                email: cells[4]?.textContent.trim() || '',
                telephone: cells[5]?.textContent.trim() || '',
                date_inscription: cells[6]?.textContent.trim() || ''
            });
        }
    });

    return participants;
}

function exportPDF() {
    const participants = getParticipantsData();

    if (participants.length === 0) {
        alert('Aucun participant à exporter !');
        return;
    }

    // Contenu HTML imprimable, avec colonnes de largeur fixe pour un alignement propre
    const content = `
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Liste des participants - {{ $evenement->nom_eve }}</title>
            <style>
                @page { size: A4 landscape; margin: 15mm; }
                * { box-sizing: border-box; }
                body { font-family: Arial, Helvetica, sans-serif; padding: 0; margin: 0; color: #1f2937; }
                h1 { color: #059669; text-align: center; border-bottom: 3px solid #059669; padding-bottom: 10px; margin: 0 0 16px 0; font-size: 22px; }
                .info { background: #f3f4f6; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; display: flex; flex-wrap: wrap; gap: 24px; font-size: 13px; }
                .info p { margin: 0; }
                table { width: 100%; border-collapse: collapse; table-layout: fixed; }
                colgroup col.col-num   { width: 5%; }
                colgroup col.col-nom   { width: 13%; }
                colgroup col.col-prenom{ width: 13%; }
                colgroup col.col-pays  { width: 12%; }
                colgroup col.col-email { width: 27%; }
                colgroup col.col-tel   { width: 15%; }
                colgroup col.col-date  { width: 15%; }
                th { background: #059669; color: white; padding: 8px 10px; text-align: left; font-size: 12px; text-transform: uppercase; letter-spacing: 0.03em; }
                td { padding: 7px 10px; border-bottom: 1px solid #e5e7eb; font-size: 12px; overflow-wrap: break-word; }
                tr:nth-child(even) td { background: #f9fafb; }
                .footer { text-align: center; margin-top: 20px; color: #6b7280; font-size: 11px; }
            </style>
        </head>
        <body>
            <h1>Liste des participants</h1>
            <div class="info">
                <p><strong>Événement :</strong> {{ $evenement->nom_eve }}</p>
                <p><strong>Date :</strong> {{ $evenement->date->format('d F Y') }}</p>
                <p><strong>Lieu :</strong> {{ $evenement->lieu ?: 'Non spécifié' }}</p>
                <p><strong>Total :</strong> ${participants.length} participants</p>
            </div>

            <table>
                <colgroup>
                    <col class="col-num">
                    <col class="col-nom">
                    <col class="col-prenom">
                    <col class="col-pays">
                    <col class="col-email">
                    <col class="col-tel">
                    <col class="col-date">
                </colgroup>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Pays</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Date d'inscription</th>
                    </tr>
                </thead>
                <tbody>
                    ${participants.map((p, i) => `
                        <tr>
                            <td>${i + 1}</td>
                            <td>${p.nom}</td>
                            <td>${p.prenom}</td>
                            <td>${p.pays}</td>
                            <td>${p.email}</td>
                            <td>${p.telephone}</td>
                            <td>${p.date_inscription}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>

            <div class="footer">
                Généré le ${new Date().toLocaleDateString('fr-FR')} à ${new Date().toLocaleTimeString('fr-FR')}
            </div>
        </body>
        </html>
    `;

    const win = window.open('', '_blank', 'width=1100,height=800');
    win.document.write(content);
    win.document.close();

    setTimeout(() => {
        win.print();
    }, 500);
}

function exportExcel() {
    const participants = getParticipantsData();

    if (participants.length === 0) {
        alert('Aucun participant à exporter !');
        return;
    }

    // On génère un tableau HTML stylé, reconnu par Excel comme un classeur (.xls)
    // -> colonnes bien délimitées, largeurs figées, en-tête mis en forme.
    const rowsHtml = participants.map((p, i) => `
        <tr>
            <td>${i + 1}</td>
            <td>${p.nom}</td>
            <td>${p.prenom}</td>
            <td>${p.pays}</td>
            <td>${p.email}</td>
            <td>${p.telephone}</td>
            <td>${p.date_inscription}</td>
        </tr>
    `).join('');

    const excelHtml = `
        <html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:o2="urn:schemas-microsoft-com:office:excel">
        <head>
            <meta charset="UTF-8">
            <style>
                table { border-collapse: collapse; font-family: Calibri, Arial, sans-serif; font-size: 11pt; }
                col.col-num    { width: 40px; }
                col.col-nom    { width: 140px; }
                col.col-prenom { width: 140px; }
                col.col-pays   { width: 120px; }
                col.col-email  { width: 220px; }
                col.col-tel    { width: 140px; }
                col.col-date   { width: 140px; }
                th {
                    background-color: #059669;
                    color: #ffffff;
                    font-weight: bold;
                    text-align: left;
                    padding: 6px 8px;
                    border: 1px solid #047857;
                }
                td {
                    padding: 5px 8px;
                    border: 1px solid #d1d5db;
                    mso-number-format: "\\@"; /* force le texte pour préserver les zéros initiaux des téléphones */
                }
                tr:nth-child(even) td { background-color: #f9fafb; }
            </style>
        </head>
        <body>
            <table>
                <colgroup>
                    <col class="col-num">
                    <col class="col-nom">
                    <col class="col-prenom">
                    <col class="col-pays">
                    <col class="col-email">
                    <col class="col-tel">
                    <col class="col-date">
                </colgroup>
                <thead>
                    <tr>
                        <th>N°</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Pays</th>
                        <th>Email</th>
                        <th>Téléphone</th>
                        <th>Date d'inscription</th>
                    </tr>
                </thead>
                <tbody>
                    ${rowsHtml}
                </tbody>
            </table>
        </body>
        </html>
    `;

    const blob = new Blob(['\uFEFF' + excelHtml], { type: 'application/vnd.ms-excel;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', `participants_{{ $evenement->nom_eve }}.xls`);
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
    URL.revokeObjectURL(url);
}

// Autres fonctions existantes
document.addEventListener('DOMContentLoaded', () => {
    // Gestion des modals participants
    const modalEditParticipant = document.getElementById('modalEditParticipant');
    const modalDeleteParticipant = document.getElementById('modalDeleteParticipant');
    const closeButtons = document.querySelectorAll('.closeParticipantModalBtn, .closeDeleteParticipantModalBtn');

    // Fermer les modals
    closeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            modalEditParticipant?.classList.add('hidden');
            modalDeleteParticipant?.classList.add('hidden');
        });
    });

    // Fermer en cliquant sur le fond
    [modalEditParticipant, modalDeleteParticipant].forEach(modal => {
        modal?.addEventListener('click', (e) => {
            if (e.target === modal) modal.classList.add('hidden');
        });
    });

    // Fermer avec Échap
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            modalEditParticipant?.classList.add('hidden');
            modalDeleteParticipant?.classList.add('hidden');
        }
    });
});

function openEditParticipantModal(participant) {
    document.getElementById('edit_nom').value = participant.nom || '';
    document.getElementById('edit_prenom').value = participant.prenom || '';
    document.getElementById('edit_pays').value = participant.pays || '';
    document.getElementById('edit_email').value = participant.email || '';
    document.getElementById('edit_indicatif').value = participant.indicatif_pays || '';
    document.getElementById('edit_telephone').value = participant.telephone || '';
    document.getElementById('editParticipantForm').action = '/participant/' + participant.id;
    document.getElementById('modalEditParticipant').classList.remove('hidden');
}

function openDeleteParticipantModal(id, name) {
    document.getElementById('deleteParticipantName').textContent = '"' + name + '"';
    document.getElementById('deleteParticipantForm').action = "{{ route('participant.destroy', ':id') }}".replace(':id', id);
    document.getElementById('modalDeleteParticipant').classList.remove('hidden');
}

// Filtre de recherche
function filterTable() {
    const query = document.getElementById('searchInput').value.toLowerCase();

    // Desktop
    document.querySelectorAll('#participantsTable tbody tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(query) ? '' : 'none';
    });

    // Mobile
    document.querySelectorAll('#mobileParticipantsList > div').forEach(card => {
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
        gap: 0.5rem;
        align-items: center;
    }
    .pagination li {
        display: inline-block;
    }
    .pagination li a, .pagination li span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2rem;
        height: 2rem;
        padding: 0 0.5rem;
        border-radius: 0.5rem;
        font-size: 0.875rem;
        color: #4b5563;
        text-decoration: none;
        transition: all 0.2s;
    }
    .pagination li a:hover {
        background-color: #f3f4f6;
        color: #059669;
    }
    .pagination li.active span {
        background-color: #059669;
        color: white;
    }
    .pagination li.disabled span {
        color: #9ca3af;
        cursor: not-allowed;
    }
</style>
@endsection