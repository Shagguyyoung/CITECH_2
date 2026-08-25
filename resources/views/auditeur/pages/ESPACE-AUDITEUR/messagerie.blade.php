@extends('auditeur.layouts.app')

@section('title', 'Messagerie')

@section('content')

<div class="min-h-screen bg-gray-50">

    {{-- EN-TÊTE AVEC GRADIENT --}}
        <div class="bg-[#f24c21] shadow-md p-4">
    @php
    $user = session('auditeur');
    
    if (!$user) {
        $ecoleNom = 'CITECH';
        $ecoleLogo = asset('assets/upload/img/logo-1.jpeg');
    } else {
        $auditeur = \App\Models\Auditeur::with([
            'classes.filiere.ecole'
        ])->find($user->id_auditeur ?? $user->id);
        
        $ecoleNom = 'CITECH';
        $ecoleLogo = asset('assets/upload/img/logo-1.jpeg');
        
        if ($auditeur && $auditeur->classes && $auditeur->classes->isNotEmpty()) {
            $classe = $auditeur->classes->first();
            
            if ($classe->filiere && $classe->filiere->ecole) {
                $ecole = $classe->filiere->ecole;
                $ecoleNom = $ecole->nom ?? 'CITECH';
                
                $image = \App\Models\Image::whereRaw('UPPER(related_type) = ?', ['ECOLE'])
                    ->where('related_id', $ecole->id)
                    ->first();
                
                if ($image && $image->path) {
                    $ecoleLogo = asset($image->path);
                }
            }
        }
    }
@endphp

<div class="  p-4">
    <div class="flex items-center justify-center space-x-4 md:space-x-6">
        <!-- Logo gauche -->
        <img src="{{ $ecoleLogo }}" 
             alt="{{ $ecoleNom }}"
             class="w-12 h-12 md:w-16 md:h-16 rounded-lg  p-1 shadow-md">
        
        <!-- Titre -->
        <h1 class="text-lg md:text-2xl font-bold text-white text-center">
            Messagerie
        </h1>
        
        <!-- Logo droit -->
        <img src="{{ $ecoleLogo }}" 
             alt="{{ $ecoleNom }}"
             class="w-12 h-12 md:w-16 md:h-16 rounded-lg  p-1 shadow-md">
    </div>
</div>
</div>

    {{-- CONTENU PRINCIPAL --}}
    <div class="max-w-7xl mx-auto px-6 py-8">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- SECTION PRINCIPALE --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- LISTE DES MESSAGES --}}
                <div class="bg-white rounded-xl shadow-lg border border-gray-200">
                    <div class="flex items-center justify-between p-6 border-b border-gray-200">
                        <div class="flex items-center gap-3">
                            <i class="fas fa-inbox text-[#f24c21] text-2xl"></i>
                            <h2 class="text-2xl font-bold text-gray-800">Boîte de réception</h2>
                        </div>
                        <span class="px-4 py-2 bg-gray-100 text-[#f24c21] rounded-full text-sm font-semibold">
                            {{ count($fichiers) }} message(s)
                        </span>
                    </div>

                    {{-- Table des messages --}}
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50 border-b-2 border-[#f24c21]">
                                <tr>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">
                                        <i class="fas fa-envelope mr-2 text-[#f24c21]"></i>Titre
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">
                                        <i class="fas fa-calendar mr-2 text-[#f24c21]"></i>Date
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">
                                        <i class="fas fa-paperclip mr-2 text-[#f24c21]"></i>Fichier
                                    </th>
                                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-800 uppercase tracking-wider">
                                        <i class="fas fa-cog mr-2 text-[#f24c21]"></i>Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($fichiers as $fichier)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4">
                                            <div class="flex items-start gap-3">
                                                <div class="w-10 h-10 bg-gray-100 rounded-full flex items-center justify-center flex-shrink-0">
                                                    <i class="fas fa-file-alt text-[#f24c21]"></i>
                                                </div>
                                                <div class="flex-1">
                                                    <p class="font-semibold text-gray-800">{{ $fichier->titre }}</p>
                                                    @if($fichier->texte)
                                                        <p class="text-sm text-gray-600 line-clamp-2 mt-1">{{ $fichier->texte }}</p>
                                                    @endif
                                                    @if($fichier->signature)
                                                        <p class="text-xs text-gray-500 italic mt-1">- {{ $fichier->signature }}</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 text-sm text-gray-500">
                                            <i class="fas fa-clock mr-2 text-[#f24c21]"></i>
                                            {{ $fichier->created_at->diffForHumans() }}
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($fichier->file_path)
                                                <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-semibold">
                                                    <i class="fas fa-file-pdf mr-1"></i>
                                                    {{ strtoupper(pathinfo($fichier->file_path, PATHINFO_EXTENSION)) }}
                                                </span>
                                            @else
                                                <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs">
                                                    Aucun fichier
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4">
                                            <button onclick="viewMessage({{ json_encode($fichier) }})"
                                                    class="px-4 py-2 bg-gray-100 text-gray-800 hover:bg-gray-200 transition font-semibold text-sm rounded-lg border border-gray-300">
                                                <i class="fas fa-eye mr-1 text-[#f24c21]"></i>Voir
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-12 text-center">
                                            <div class="flex flex-col items-center justify-center">
                                                <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-4 animate-pulse">
                                                    <i class="fas fa-inbox text-gray-400 text-4xl"></i>
                                                </div>
                                                <h3 class="text-xl font-bold text-gray-700 mb-2">Aucun message disponible</h3>
                                                <p class="text-gray-500 mb-2">Votre boîte de réception est vide pour le moment</p>
                                                <div class="bg-orange-50 border border-orange-200 rounded-lg p-4 mt-4 max-w-md">
                                                    <p class="text-sm text-gray-800">
                                                        <i class="fas fa-info-circle mr-2 text-[#db6344]"></i>
                                                        Les messages de l'administration apparaîtront ici en fonction de votre filière et de votre classe.
                                                    </p>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination (vide pour l'instant) --}}
                    <div class="flex flex-col sm:flex-row justify-between items-center p-6 border-t border-gray-200 gap-4 text-sm text-gray-600">
                        <div>Affichage de 0 à 0 sur 0 messages</div>
                        <div class="flex gap-4">
                            <button disabled class="px-4 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                                <i class="fas fa-chevron-left mr-2"></i>Précédent
                            </button>
                            <button disabled class="px-4 py-2 bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed">
                                Suivant<i class="fas fa-chevron-right ml-2"></i>
                            </button>
                        </div>
                    </div>
                </div>

                {{-- CONSEILS D'UTILISATION --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-lightbulb text-[#f24c21] text-2xl"></i>
                        <h2 class="text-2xl font-bold text-gray-800">Conseils d'utilisation</h2>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div class="flex items-start gap-4 p-4 bg-blue-50 rounded-xl border border-blue-200">
                            <div class="w-10 h-10 bg-blue-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-bell text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Notifications</h4>
                                <p class="text-sm text-gray-600">
                                    Vous recevrez un email pour chaque nouveau message
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-green-50 rounded-xl border border-green-200">
                            <div class="w-10 h-10 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-reply text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Réponses</h4>
                                <p class="text-sm text-gray-600">
                                    Répondez rapidement aux messages de l'administration
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="w-10 h-10 bg-[#f24c21] rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-paperclip text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Pièces jointes</h4>
                                <p class="text-sm text-gray-600">
                                    Vous pouvez joindre des fichiers à vos messages
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="w-10 h-10 bg-[#f24c21] rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Délai de réponse</h4>
                                <p class="text-sm text-gray-600">
                                    L'administration répond sous 48h ouvrées
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            {{-- SIDEBAR PROFIL --}}
            <div class="space-y-6">
                {{-- CARTE PROFIL --}}
                <div class="bg-[#f24c21] rounded-xl shadow-lg p-6 text-white">
                    <div class="text-center mb-4">
                        <div class="mx-auto w-36 h-36 rounded-full overflow-hidden
            bg-gray-100
            border-4 border-white
            shadow-2xl
            flex items-center justify-center
            mb-6">

    @if(!empty($user->photo) && Storage::disk('public')->exists($user->photo))
        <img
            src="{{ asset('storage/' . $user->photo) }}"
            alt="Photo de {{ $user->nom }}"
            class="w-full h-full object-cover"
        >
    @else
        <div class="w-full h-full bg-[#f24c21] flex items-center justify-center">
            <span class="text-white text-4xl font-bold">
                {{ strtoupper(substr($user->nom, 0, 1)) }}{{ strtoupper(substr($user->prenoms, 0, 1)) }}
            </span>
        </div>
    @endif

</div>

                        <h3 class="font-bold text-lg">{{ $user->nom }} {{ $user->prenoms }}</h3>
                        <p class="text-white/80 text-sm">Auditeur</p>
                    </div>
                </div>

                {{-- MES CLASSES --}}
                @if($auditeur->classes->count() > 0)
                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-graduation-cap text-[#f24c21]"></i>
                            Mes Classes
                        </h4>
                        <div class="space-y-3">
                            @foreach($auditeur->classes as $classe)
                                <div class="bg-gray-50 rounded-lg p-3 border border-gray-200">
                                    <div class="flex items-center gap-2 mb-1">
                                        <i class="fas fa-bookmark text-[#f24c21] text-sm"></i>
                                        <p class="font-semibold text-gray-800 text-sm">{{ $classe->nom }}</p>
                                    </div>
                                    @if($classe->filiere)
                                        <p class="text-xs text-gray-600 ml-5">
                                            Filière: {{ $classe->filiere->nom }}
                                        </p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-xs text-gray-500 flex items-start gap-2">
                                <i class="fas fa-info-circle text-[#f24c21] mt-0.5"></i>
                                <span>Vous recevez les messages destinés à vos classes</span>
                            </p>
                        </div>
                    </div>
                @endif

                {{-- INFORMATIONS --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-info-circle text-[#f24c21]"></i>
                        Mes Informations
                    </h4>
                    <div class="space-y-3 text-sm">
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-id-card text-[#f24c21] mt-1"></i>
                            <div>
                                <p class="text-gray-500 text-xs">Matricule</p>
                                <p class="font-semibold text-gray-800">{{ $user->Matricule ?? 'N/A' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-envelope text-[#f24c21] mt-1"></i>
                            <div>
                                <p class="text-gray-500 text-xs">Email</p>
                                <p class="font-semibold text-gray-800 break-all">{{ $user->mail }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-lg">
                            <i class="fas fa-phone text-[#f24c21] mt-1"></i>
                            <div>
                                <p class="text-gray-500 text-xs">Téléphone</p>
                                <p class="font-semibold text-gray-800">{{ $user->indicatif_pays }} {{ $user->contact_tel }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- STATISTIQUES MESSAGERIE --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-bar text-[#f24c21]"></i>
                        Statistiques
                    </h4>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-envelope text-[#f24c21] text-xl"></i>
                                <span class="font-medium text-gray-700">Non lus</span>
                            </div>
                            <span class="px-3 py-1 bg-[#f24c21] text-white rounded-full text-sm font-bold">0</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-envelope-open text-[#f24c21] text-xl"></i>
                                <span class="font-medium text-gray-700">Lus</span>
                            </div>
                            <span class="px-3 py-1 bg-[#f24c21] text-white rounded-full text-sm font-bold">0</span>
                        </div>
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex items-center gap-3">
                                <i class="fas fa-paper-plane text-[#f24c21] text-xl"></i>
                                <span class="font-medium text-gray-700">Envoyés</span>
                            </div>
                            <span class="px-3 py-1 bg-[#f24c21] text-white rounded-full text-sm font-bold">0</span>
                        </div>
                    </div>
                </div>

                {{-- ACTIONS --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-cog text-[#f24c21]"></i>
                        Actions Rapides
                    </h4>
                    <div class="space-y-3">
                        <a href="{{ route('auditeur.profil') }}"
                           class="flex items-center gap-3 px-4 py-3 bg-[#f24c21] hover:bg-black text-white rounded-lg transition-all">
                            <i class="fas fa-user-edit"></i>
                            <span class="font-medium">Modifier Mon Profil</span>
                        </a>
                       
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- MODAL DÉTAIL MESSAGE --}}
<div id="messageModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 transition-all duration-300">
    <div class="bg-white rounded-3xl shadow-2xl max-w-4xl w-full max-h-[90vh] overflow-y-auto transform transition-all duration-300 scale-95 opacity-0" id="modalContent">

        {{-- HEADER AVEC GRADIENT --}}
        <div class="sticky top-0 z-10 bg-[#f24c21] px-8 py-8 relative overflow-hidden">
            {{-- Pattern de fond animé --}}
            <div class="absolute inset-0 opacity-10">
                <div class="absolute inset-0"></div>
            </div>

            <div class="relative z-10">
                <div class="flex items-start justify-between gap-4">
                    <div class="flex-1">
                        {{-- Icon animé --}}
                        <div class="inline-flex items-center justify-center w-14 h-14 bg-white/20 backdrop-blur-md rounded-2xl mb-4 animate-pulse">
                            <i class="fas fa-envelope-open-text text-white text-2xl"></i>
                        </div>

                        {{-- Titre du message --}}
                        <h3 id="modalTitre" class="text-3xl font-bold text-white mb-2 leading-tight"></h3>

                        {{-- Date avec icon --}}
                        <div class="flex items-center gap-2 text-white/90">
                            <i class="fas fa-calendar-alt"></i>
                            <span id="modalDate" class="text-sm font-medium"></span>
                        </div>
                    </div>

                    {{-- Bouton fermer --}}
                    <button onclick="closeModal()"
                            class="flex-shrink-0 w-10 h-10 flex items-center justify-center bg-white/20 hover:bg-white/30 backdrop-blur-md text-white rounded-xl transition-all duration-300 hover:rotate-90 group">
                        <svg class="w-5 h-5 transition-transform group-hover:scale-110" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- CONTENU DU MODAL --}}
        <div class="p-8 space-y-6">

            {{-- DESCRIPTION SECTION --}}
            <div id="modalTexteContainer" class="hidden transform transition-all duration-300">
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 hover:shadow-lg transition-shadow duration-300">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-[#f24c21] rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-align-left text-white"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800">Description</h4>
                    </div>
                    <div id="modalTexte" class="text-gray-700 leading-relaxed pl-13"></div>
                </div>
            </div>

            {{-- MESSAGE PRINCIPAL SECTION --}}
            <div id="modalMessageContainer" class="hidden transform transition-all duration-300">
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200 hover:shadow-lg transition-shadow duration-300 relative overflow-hidden">
                    {{-- Accent bar --}}
                    <div class="absolute left-0 top-0 bottom-0 w-1.5 bg-[#f24c21]"></div>

                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-[#f24c21] rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-comment-dots text-white"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800">Message</h4>
                    </div>
                    <div id="modalMessage" class="text-gray-800 leading-relaxed pl-13 font-medium"></div>
                </div>
            </div>

            {{-- SIGNATURE SECTION --}}
            <div id="modalSignatureContainer" class="hidden transform transition-all duration-300">
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-[#f24c21] rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-signature text-white"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800">Signé par</h4>
                    </div>
                    <p id="modalSignature" class="text-gray-700 italic font-medium pl-13 text-lg"></p>
                </div>
            </div>

            {{-- FICHIER ATTACHÉ SECTION --}}
            <div id="modalFichierContainer" class="hidden transform transition-all duration-300">
                <div class="bg-gray-50 rounded-2xl p-6 border border-gray-200">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 bg-[#f24c21] rounded-xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-paperclip text-white"></i>
                        </div>
                        <h4 class="text-lg font-bold text-gray-800">Fichier joint</h4>
                    </div>
                    <a id="modalFichierLink"
                       target="_blank"
                       class="group inline-flex items-center gap-3 px-6 py-4 bg-[#f24c21] hover:bg-black text-white rounded-xl font-semibold shadow-lg transition-all duration-300 transform hover:scale-105 ml-13">
                        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center group-hover:animate-bounce">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <span>Télécharger le fichier</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                </div>
            </div>

            {{-- FOOTER ACTIONS --}}
            <div class="flex items-center justify-between pt-6 border-t border-gray-200">
                <div class="flex items-center gap-2 text-sm text-gray-500">
                    <i class="fas fa-info-circle text-[#f24c21]"></i>
                    <span>Message de l'administration</span>
                </div>
                <button onclick="closeModal()"
                        class="group px-8 py-3 bg-black hover:bg-gray-800 text-white rounded-xl font-semibold shadow-lg transition-all duration-300 transform hover:scale-105">
                    <span class="flex items-center gap-2">
                        <i class="fas fa-times"></i>
                        Fermer
                    </span>
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function viewMessage(fichier) {
    // Remplir le modal avec les données
    document.getElementById('modalTitre').textContent = fichier.titre;
    document.getElementById('modalDate').textContent = new Date(fichier.created_at).toLocaleDateString('fr-FR', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });

    // Description
    const texteContainer = document.getElementById('modalTexteContainer');
    const texteElement = document.getElementById('modalTexte');
    if (fichier.texte) {
        texteElement.textContent = fichier.texte;
        texteContainer.classList.remove('hidden');
    } else {
        texteContainer.classList.add('hidden');
    }

    // Message
    const messageContainer = document.getElementById('modalMessageContainer');
    const messageElement = document.getElementById('modalMessage');
    if (fichier.message) {
        messageElement.textContent = fichier.message;
        messageContainer.classList.remove('hidden');
    } else {
        messageContainer.classList.add('hidden');
    }

    // Signature
    const signatureContainer = document.getElementById('modalSignatureContainer');
    const signatureElement = document.getElementById('modalSignature');
    if (fichier.signature) {
        signatureElement.textContent = fichier.signature;
        signatureContainer.classList.remove('hidden');
    } else {
        signatureContainer.classList.add('hidden');
    }

    // Fichier
    const fichierContainer = document.getElementById('modalFichierContainer');
    const fichierLink = document.getElementById('modalFichierLink');
    if (fichier.file_path) {
        fichierLink.href = '/fichiers/' + fichier.file_path;
        fichierContainer.classList.remove('hidden');
    } else {
        fichierContainer.classList.add('hidden');
    }

    // Afficher le modal avec animation
    const modal = document.getElementById('messageModal');
    const modalContent = document.getElementById('modalContent');

    modal.classList.remove('hidden');

    // Forcer le reflow pour que l'animation fonctionne
    modal.offsetHeight;

    // Ajouter les classes d'animation
    setTimeout(() => {
        modalContent.classList.remove('scale-95', 'opacity-0');
        modalContent.classList.add('scale-100', 'opacity-100');
    }, 10);
}

function closeModal() {
    const modal = document.getElementById('messageModal');
    const modalContent = document.getElementById('modalContent');

    // Animation de fermeture
    modalContent.classList.remove('scale-100', 'opacity-100');
    modalContent.classList.add('scale-95', 'opacity-0');

    // Cacher le modal après l'animation
    setTimeout(() => {
        modal.classList.add('hidden');
    }, 300);
}

// Fermer le modal en cliquant en dehors
document.getElementById('messageModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeModal();
    }
});

// Fermer avec la touche Échap
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        const modal = document.getElementById('messageModal');
        if (!modal.classList.contains('hidden')) {
            closeModal();
        }
    }
});
</script>

@endsection
