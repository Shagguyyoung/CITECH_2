@extends('auditeur.layouts.app')

@section('title', 'Test d\'Admission')

@section('content')

<div class="min-h-screen bg-gray-50">

    {{-- EN-TÊTE --}}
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
Test Admission        </h1>
        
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

                @if($invitations && $invitations->count() > 0)
                    {{-- LISTE DES TESTS DISPONIBLES --}}
                    @foreach($invitations as $invitation)
                        <div class="bg-white rounded-xl shadow-lg p-6 border-l-4
                            @if($invitation->statut === 'termine') border-green-500
                            @elseif($invitation->statut === 'en_cours') border-blue-500
                            @elseif($invitation->statut === 'expire') border-red-500
                            @else border-[#f24c21]
                            @endif">

                            {{-- ICÔNE ET MESSAGE SELON L'ÉTAT --}}
                            <div class="text-center mb-6">
                                @if($invitation->statut === 'termine')
                                    <div class="w-20 h-20 bg-green-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-green-200">
                                        <i class="fas fa-check-circle text-green-600 text-5xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-green-700 mb-2">Test Complété !</h3>
                                    <p class="text-gray-600">Vous avez terminé ce test avec succès</p>
                                @elseif($invitation->statut === 'en_cours')
                                    <div class="w-20 h-20 bg-blue-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-blue-200">
                                        <i class="fas fa-hourglass-half text-blue-600 text-5xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-blue-700 mb-2">Test En Cours</h3>
                                    <p class="text-gray-600">Vous avez commencé ce test, continuez où vous vous êtes arrêté</p>
                                @elseif($invitation->statut === 'expire')
                                    <div class="w-20 h-20 bg-red-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-red-200">
                                        <i class="fas fa-times-circle text-red-600 text-5xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-red-700 mb-2">Test Expiré</h3>
                                    <p class="text-gray-600">Le délai pour ce test est dépassé</p>
                                @else
                                    <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-gray-200">
                                        <i class="fas fa-clipboard-list text-[#f24c21] text-5xl"></i>
                                    </div>
                                    <h3 class="text-2xl font-bold text-gray-800 mb-2">Nouveau Test Disponible</h3>
                                    <p class="text-gray-600">Vous êtes invité à passer ce test d'admission</p>
                                @endif
                            </div>

                            {{-- INFORMATIONS DU TEST --}}
                            <div class="bg-gray-50 rounded-xl p-4 mb-6 border border-gray-200">
                                <h4 class="text-xl font-bold text-gray-800 mb-3 flex items-center gap-2">
                                    <i class="fas fa-info-circle text-[#f24c21]"></i>
                                    {{ $invitation->test->titre }}
                                </h4>
                                @if($invitation->test->description)
                                    <p class="text-gray-700 mb-4">{{ $invitation->test->description }}</p>
                                @endif

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                                        <i class="fas fa-clock text-[#f24c21] text-2xl"></i>
                                        <div>
                                            <p class="text-xs text-gray-500 font-semibold">Durée</p>
                                            <p class="font-bold text-gray-800 text-lg">{{ $invitation->test->duree_minutes }} min</p>
                                        </div>
                                    </div>

                                    @if($invitation->date_limite)
                                    <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                                        <i class="fas fa-calendar-times text-red-600 text-2xl"></i>
                                        <div>
                                            <p class="text-xs text-gray-500 font-semibold">Date limite</p>
                                            <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($invitation->date_limite)->format('d/m/Y H:i') }}</p>
                                        </div>
                                    </div>
                                    @endif

                                    <div class="flex items-center gap-3 p-3 bg-white rounded-lg shadow-sm border border-gray-100">
                                        <i class="fas fa-calendar-check text-[#f24c21] text-2xl"></i>
                                        <div>
                                            <p class="text-xs text-gray-500 font-semibold">Invité le</p>
                                            <p class="font-bold text-gray-800">{{ \Carbon\Carbon::parse($invitation->date_invitation)->format('d/m/Y') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- STATUT ET ACTION --}}
                            <div class="flex justify-between items-center">
                                <span class="px-4 py-2 rounded-full text-sm font-bold
                                    @if($invitation->statut === 'termine') bg-green-100 text-green-800
                                    @elseif($invitation->statut === 'en_cours') bg-blue-100 text-blue-800
                                    @elseif($invitation->statut === 'expire') bg-red-100 text-red-800
                                    @else bg-gray-100 text-[#f24c21]
                                    @endif">
                                    @if($invitation->statut === 'termine') ✓ Terminé
                                    @elseif($invitation->statut === 'en_cours') ⏳ En cours
                                    @elseif($invitation->statut === 'expire') ⚠ Expiré
                                    @else 📋 À faire
                                    @endif
                                </span>

                                @if($invitation->statut === 'invite' || $invitation->statut === 'en_cours')
                                    <a href="{{ route('auditeur.test.passer', $invitation->test->id) }}"
                                       class="px-6 py-3 bg-[#f24c21] text-white rounded-lg font-bold hover:bg-black transition-all flex items-center gap-2">
                                        <i class="fas fa-play-circle"></i>
                                        @if($invitation->statut === 'en_cours') Continuer le test @else Commencer le test @endif
                                    </a>
                                @elseif($invitation->statut === 'termine')
                                    <button disabled class="px-6 py-3 bg-green-50 text-green-700 rounded-lg font-bold cursor-not-allowed flex items-center gap-2 border border-green-200">
                                        <i class="fas fa-check-double"></i>
                                        Test complété
                                    </button>
                                @else
                                    <button disabled class="px-6 py-3 bg-red-50 text-red-700 rounded-lg font-bold cursor-not-allowed flex items-center gap-2 border border-red-200">
                                        <i class="fas fa-ban"></i>
                                        Test expiré
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                @else
                    {{-- STATUT DU TEST SI AUCUNE INVITATION --}}
                    <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200">
                        <div class="text-center py-12">
                            {{-- Icône --}}
                            <div class="w-24 h-24 bg-gray-50 rounded-full flex items-center justify-center mx-auto mb-6 border border-gray-200">
                                <i class="fas fa-clock text-[#f24c21] text-5xl"></i>
                            </div>

                            {{-- Titre --}}
                            <h2 class="text-3xl font-bold text-gray-800 mb-4">
                                Aucun test disponible
                            </h2>

                            {{-- Message --}}
                            <p class="text-lg text-gray-600 max-w-2xl mx-auto mb-8">
                                Vous n'avez pas encore été invité pour participer au test d'admission.
                                Vous recevrez une notification par email lorsque le test sera disponible.
                            </p>

                            {{-- Divider --}}
                            <div class="flex items-center gap-4 max-w-md mx-auto mb-8">
                                <div class="flex-1 h-px bg-gray-200"></div>
                                <i class="fas fa-hourglass-half text-gray-400"></i>
                                <div class="flex-1 h-px bg-gray-200"></div>
                            </div>

                            {{-- Info supplémentaire --}}
                            <div class="inline-flex items-center gap-3 px-6 py-4 bg-gray-50 rounded-xl border border-gray-200">
                                <i class="fas fa-info-circle text-[#f24c21] text-xl"></i>
                                <p class="text-sm text-gray-800 font-medium">
                                    Consultez régulièrement votre messagerie pour ne pas manquer l'invitation
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                {{-- INFORMATIONS SUR LE TEST --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-graduation-cap text-[#f24c21] text-2xl"></i>
                        <h2 class="text-2xl font-bold text-gray-800">À propos du test</h2>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="w-10 h-10 bg-[#f24c21] rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-calendar-check text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Invitation</h4>
                                <p class="text-sm text-gray-600">
                                    Vous recevrez une invitation par email avec la date et l'heure du test
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="w-10 h-10 bg-[#f24c21] rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-laptop text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Format</h4>
                                <p class="text-sm text-gray-600">
                                    Le test se déroulera en ligne via notre plateforme sécurisée
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="w-10 h-10 bg-[#f24c21] rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-check-circle text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Préparation</h4>
                                <p class="text-sm text-gray-600">
                                    Assurez-vous d'avoir une connexion internet stable et un environnement calme
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <div class="w-10 h-10 bg-[#f24c21] rounded-full flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-white"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-800 mb-1">Contact</h4>
                                <p class="text-sm text-gray-600">
                                    Pour toute question, contactez l'administration via votre messagerie
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ACTIONS RAPIDES --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-rocket text-[#f24c21] text-2xl"></i>
                        <h2 class="text-2xl font-bold text-gray-800">Actions disponibles</h2>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <a href="{{ route('auditeur.messagerie') }}"
                           class="flex items-center gap-4 p-5 bg-gray-50 rounded-xl border border-gray-200 hover:shadow-lg hover:bg-gray-100 transition-all group">
                            <div class="w-14 h-14 bg-[#f24c21] rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fas fa-envelope text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg mb-1">Messagerie</h3>
                                <p class="text-sm text-[#f24c21]">Contacter l'administration</p>
                            </div>
                        </a>

                        <a href="{{ route('auditeur.dossier') }}"
                           class="flex items-center gap-4 p-5 bg-gray-50 rounded-xl border border-gray-200 hover:shadow-lg hover:bg-gray-100 transition-all group">
                            <div class="w-14 h-14 bg-[#f24c21] rounded-full flex items-center justify-center flex-shrink-0 group-hover:scale-110 transition-transform">
                                <i class="fas fa-folder-open text-white text-xl"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-gray-800 text-lg mb-1">Mon dossier</h3>
                                <p class="text-sm text-[#f24c21]">Consulter votre dossier</p>
                            </div>
                        </a>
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

                {{-- STATUT --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-line text-[#f24c21]"></i>
                        Statut du Test
                    </h4>
                    <div class="space-y-3">
                        <div class="p-4 bg-gray-50 rounded-xl border border-gray-200 text-center">
                            <i class="fas fa-hourglass-half text-[#f24c21] text-3xl mb-3"></i>
                            <p class="font-bold text-gray-800 mb-1">En attente</p>
                            <p class="text-sm text-[#f24c21]">Vous serez notifié par email</p>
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

@endsection
