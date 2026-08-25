    @extends('auditeur.layouts.app')

    @section('title', 'Accueil')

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

        <div class="  ">
            <div class="flex items-center justify-center space-x-4 md:space-x-6">
                <!-- Logo gauche -->
                <img src="{{ $ecoleLogo }}"
                    alt="{{ $ecoleNom }}"
                    class="w-12 h-12 md:w-16 md:h-16 rounded-lg p-1 shadow-md">

                <!-- Titre -->
                <h1 class="text-lg md:text-2xl font-bold text-white text-center">
                    Votre Espace Auditeur
                </h1>

                <!-- Logo droit -->
                <img src="{{ $ecoleLogo }}"
                    alt="{{ $ecoleNom }}"
                    class="w-12 h-12 md:w-16 md:h-16 rounded-lg p-1 shadow-md">
            </div>
        </div>
        </div>

        <div class="min-h-screen bg-gray-50">

            {{-- CONTENU PRINCIPAL --}}
            <div class="max-w-7xl mx-auto px-6 py-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    {{-- SECTION PRINCIPALE --}}
                    <div class="lg:col-span-2 space-y-6">

                        {{-- INFORMATIONS BANCAIRES --}}
                        <div class="bg-gray-50 rounded-xl p-6 space-y-4">

                            @if(strtoupper(trim($user->centre_seminaire ?? '')) === 'BANGUI')
                                {{-- INFORMATIONS BANCAIRES BANGUI --}}
                                <div class="grid grid-cols-1 gap-4">

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Banque</p>
                                        <p class="text-black text-base font-bold">ECOBANK CENTRAFRIQUE S.A. - BANGUI</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Intitulé du compte</p>
                                        <p class="text-black text-base font-bold">CFPAC CAF MASTERS</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Code banque</p>
                                        <p class="text-black text-lg font-bold tracking-wider">20001</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Code guichet</p>
                                        <p class="text-black text-lg font-bold tracking-wider">00008</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">N° de compte</p>
                                        <p class="text-black text-lg font-bold tracking-wider">33650003560</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">RIB (Clé)</p>
                                        <p class="text-black text-lg font-bold tracking-wider">72</p>
                                    </div>

                                </div>

                                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-100">
                                    <p class="text-[#f24c21] text-xs uppercase font-semibold mb-2">Code SWIFT</p>
                                    <p class="text-black text-xl font-bold tracking-wider">ECOCCFCF</p>
                                </div>

                            @else
                                {{-- INFORMATIONS BANCAIRES ABIDJAN (PAR DÉFAUT) --}}

                                {{-- COMPTE 1 --}}
                                <p class="text-black text-sm font-semibold mb-2">Compte UBA</p>
                                <div class="grid grid-cols-1 gap-4">

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Banque</p>
                                        <p class="text-black text-base font-bold">UBA - Agence Treichville - Abidjan</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Intitulé du compte</p>
                                        <p class="text-black text-base font-bold">CAF EXECUTIVE MASTER OF ENGINEERING</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Code banque</p>
                                        <p class="text-black text-lg font-bold tracking-wider">CI150</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Code guichet</p>
                                        <p class="text-black text-lg font-bold tracking-wider">01002</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">N° de compte</p>
                                        <p class="text-black text-lg font-bold tracking-wider">102340000822</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">RIB (Clé)</p>
                                        <p class="text-black text-lg font-bold tracking-wider">56</p>
                                    </div>

                                </div>

                                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-100">
                                    <p class="text-[#f24c21] text-xs uppercase font-semibold mb-2">Code SWIFT</p>
                                    <p class="text-black text-xl font-bold tracking-wider">UNAFCIAB</p>
                                </div>

                                {{-- SÉPARATEUR --}}
                                <hr class="border-gray-200 my-2">

                                {{-- COMPTE 2 --}}
                                <p class="text-black text-sm font-semibold mb-2">Compte ECOBANK</p>
                                <div class="grid grid-cols-1 gap-4">

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Banque</p>
                                        <p class="text-black text-base font-bold">ECOBANK La Banque Panafricaine</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Intitulé du compte</p>
                                        <p class="text-black text-base font-bold">CAF EXECUTIVE MASTER OF ENGINEERING</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Code banque</p>
                                        <p class="text-black text-lg font-bold tracking-wider">CI059</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">Code guichet</p>
                                        <p class="text-black text-lg font-bold tracking-wider">02002</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">N° de compte</p>
                                        <p class="text-black text-lg font-bold tracking-wider">120342260002</p>
                                    </div>

                                    <div class="bg-white rounded-lg p-3 shadow-sm border border-gray-100">
                                        <p class="text-[#f24c21] text-xs uppercase font-semibold mb-1">RIB (Clé)</p>
                                        <p class="text-black text-lg font-bold tracking-wider">64</p>
                                    </div>

                                </div>

                                <div class="bg-white rounded-lg p-4 shadow-sm border border-gray-100">
                                    <p class="text-[#f24c21] text-xs uppercase font-semibold mb-2">Code SWIFT</p>
    <p class="text-black text-xl font-extrabold tracking-widest uppercase drop-shadow-md">
        ECOCCIAB
    </p>                            </div>

                            @endif

                            <div class="bg-[#f24c21]/5 border-l-4 border-[#f24c21] rounded-r-lg p-4 mt-4">
                                <div class="flex items-start gap-3">
                                    <i class="fas fa-exclamation-triangle text-[#f24c21] text-xl mt-1"></i>
                                    <div>
                                        <p class="text-black font-semibold mb-1">Important :</p>
                                        <p class="text-black text-sm">
                                            Veuillez utiliser ces informations pour effectuer vos versements bancaires.
                                            N'oubliez pas de télécharger le reçu de paiement après chaque transaction.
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
                                    bg-white
                                    border-4 border-white/30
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
                                Statut du Dossier
                            </h4>
                            <div class="space-y-3">
                                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-200">
                                    <div class="flex items-center gap-3">
                                        <i class="fas fa-exclamation-circle text-[#f24c21] text-xl"></i>
                                        <span class="font-medium text-gray-700">Modalité</span>
                                    </div>
                                    <span class="px-3 py-1 bg-[#f24c21] text-white rounded-full text-xs font-bold">Non confirmée</span>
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
                                class="flex items-center gap-3 px-4 py-3 bg-[#f24c21] text-white rounded-lg hover:shadow-lg hover:bg-black transition-all">
                                    <i class="fas fa-user-edit"></i>
                                    <span class="font-medium">Modifier Mon Profil</span>
                                </a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- JAVASCRIPT --}}
    <script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(function() {
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 right-4 bg-[#f24c21] text-white px-6 py-4 rounded-xl shadow-2xl z-50 flex items-center gap-3 animate-bounce';
            notification.innerHTML = `
                <div class="w-8 h-8 bg-white rounded-full flex items-center justify-center">
                    <i class="fas fa-check text-[#f24c21]"></i>
                </div>
                <div>
                    <p class="font-bold">Copié!</p>
                    <p class="text-sm text-white">Numéro de compte copié</p>
                </div>
            `;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'fadeOut 0.5s';
                setTimeout(() => {
                    notification.remove();
                }, 500);
            }, 2000);
        }).catch(function(err) {
            console.error('Erreur lors de la copie:', err);
        });
    }
    </script>

    @endsection
