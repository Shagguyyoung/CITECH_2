@extends('auditeur.layouts.app')

@section('title', 'Information Centre')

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
            Information du Centre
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

                {{-- INFORMATIONS SUR LE CENTRE --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-building text-[#f24c21] text-2xl"></i>
                        <h2 class="text-2xl font-bold text-gray-800">Centre de Séminaire</h2>
                    </div>

                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <div class="flex items-start gap-4 mb-4">
                            <div class="bg-[#f24c21] rounded-lg p-3 flex-shrink-0 shadow-sm">
                                <i class="fas fa-map-marker-alt text-white text-2xl"></i>
                            </div>
                            <div>
                                <p class="text-gray-700 font-semibold text-lg mb-2">
                                    Votre centre de séminaire est :
                                </p>
                                <div class="bg-white rounded-lg p-4 border border-gray-200 mt-4 shadow-sm">
                                    <p class="text-[#f24c21] font-bold text-xl">
                                        {{ $user->centre_seminaire ?? 'Non défini' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- INFORMATIONS COMPLÉMENTAIRES --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-info-circle text-[#f24c21] text-2xl"></i>
                        <h2 class="text-2xl font-bold text-gray-800">Informations Pratiques</h2>
                    </div>

                    <div class="space-y-4">
                        <div class="flex items-start gap-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                            <i class="fas fa-envelope text-[#f24c21] text-xl mt-1"></i>
                            <div>
                                <h3 class="font-bold text-gray-800 mb-1">Contact</h3>
                                <h3 class="font-bold text-gray-700 mb-1">Dr. ANNICK ATSAIN</h3>
                                <h3 class="font-bold text-gray-700 mb-1">Tél : (225) 07 07 75 22 99</h3>
                                <h3 class="font-bold text-gray-700 mb-1">Mail : aa@caf-blearn.net</h3>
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
