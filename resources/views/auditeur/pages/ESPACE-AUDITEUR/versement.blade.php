@extends('auditeur.layouts.app')

@section('title', 'Versement')

@section('content')

    {{-- ========================================
        EN-TÊTE AVEC GRADIENT
    ======================================== --}}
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
            Versement
        </h1>
        
        <!-- Logo droit -->
        <img src="{{ $ecoleLogo }}" 
             alt="{{ $ecoleNom }}"
             class="w-12 h-12 md:w-16 md:h-16 rounded-lg  p-1 shadow-md">
    </div>
</div>
</div>

    {{-- ========================================
        CONTENU PRINCIPAL
    ======================================== --}}
    <div class="max-w-7xl mx-auto px-6 py-8">

        {{-- ========================================
            MESSAGES DE NOTIFICATION
        ======================================== --}}
        @if(session('success'))
            <div class="mb-6 bg-[#f24c21] border-l-4 border-gray-700 text-white p-4 rounded-xl shadow-md animate-pulse">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-check text-black text-lg"></i>
                    </div>
                    <div>
                        <p class="font-bold text-lg">Succès!</p>
                        <p class="text-sm text-gray-300">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 bg-[#f24c21] border-l-4 border-[#c13d1b] text-white p-4 rounded-xl shadow-md">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-exclamation-triangle text-[#f24c21] text-lg"></i>
                    </div>
                    <div>
                        <p class="font-bold text-lg">Erreur!</p>
                        <p class="text-sm text-white/90">{{ session('error') }}</p>
                    </div>
                </div>
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 bg-[#f24c21] border-l-4 border-[#c13d1b] text-white p-4 rounded-xl shadow-md">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 bg-white rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-[#f24c21] text-lg"></i>
                    </div>
                    <div>
                        <p class="font-bold text-lg mb-2">Erreurs de validation:</p>
                        <ul class="list-disc list-inside space-y-1 text-sm text-white/90">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        {{-- ========================================
            GRILLE PRINCIPALE
        ======================================== --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            {{-- ========================================
                SECTION FORMULAIRES DE PAIEMENT
            ======================================== --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- INFORMATIONS SUR LES MODES DE RÈGLEMENT --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">

    <!-- MESSAGE IMPORTANT -->
    <div class="bg-yellow-50 border border-yellow-300 rounded-xl p-4 mb-6 text-gray-800">
        <p class="font-semibold mb-2 flex items-center gap-2">
            <i class="fas fa-exclamation-triangle text-[#f24c21]"></i>
            Information importante
        </p>
        <p class="text-sm leading-relaxed">
            <strong>Avant d’effectuer tout versement</strong>, veuillez impérativement contacter le
            <strong>service de Financier au : +225 0714208660</strong> afin d’obtenir les informations exactes des
            <strong>différents comptes officiels</strong> sur lesquels les dépôts peuvent être effectués.
            <br><br>
            <strong>Les informations ci-dessous sont à renseigner uniquement après avoir effectué le versement</strong>,
            afin de permettre la vérification et la validation de votre paiement.
        </p>
    </div>

    <!-- TITRE -->
    <div class="flex items-center gap-3 mb-6">
        <i class="fas fa-info-circle text-[#f24c21] text-2xl"></i>
        <h2 class="text-2xl font-bold text-gray-800">Modes de Règlement</h2>
    </div>

    <!-- CONTENU -->
    <div class="bg-gray-50 rounded-xl p-5 border border-gray-200">
        <p class="text-gray-700 mb-3 font-medium">
            Vous avez 3 possibilités pour régler vos frais de scolarité :
        </p>
        <ul class="space-y-3 text-gray-600">
            <li class="flex items-start gap-3">
                <i class="fas fa-credit-card text-[#f24c21] mt-1"></i>
                <span><strong>Paiement en ligne</strong> : Visa et Master Card (Frais de transaction 5%)</span>
            </li>
            <li class="flex items-start gap-3">
                <i class="fas fa-mobile-alt text-[#f24c21] mt-1"></i>
                <span><strong>Mobile Money</strong> : Orange Money, MTN Mobile Money, Moov Money, Wave</span>
            </li>
            <li class="flex items-start gap-3">
                <i class="fas fa-university text-[#f24c21] mt-1"></i>
                <span><strong>Virement / Dépôt bancaire</strong> : puis téléchargement du reçu de paiement</span>
            </li>
        </ul>
    </div>

</div>


                {{-- PAIEMENT EN LIGNE --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-credit-card text-[#f24c21] text-2xl"></i>
                        <h2 class="text-2xl font-bold text-gray-800">Paiement en Ligne</h2>
                    </div>

                    <form action="" method="POST">
                        @csrf
                        <div class="space-y-6">
                            <div>
                                <label for="montant_online" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-dollar-sign text-[#f24c21] mr-2"></i>Montant (FCFA)
                                </label>
                                <input type="number"
                                       id="montant_online"
                                       name="montant"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all"
                                       placeholder="Entrez le montant à payer"
                                       required>
                            </div>

                            <div class="bg-gray-50 rounded-xl p-6 border-2 border-dashed border-gray-300">
                                <div class="flex items-center gap-4">
                                    <input type="radio" id="paypal" name="payment_method" value="paypal" class="w-5 h-5 text-[#f24c21] cursor-pointer" checked>
                                    <label for="paypal" class="flex items-center gap-3 cursor-pointer">
                                        <img src="{{ asset('assets/upload/img/pay-pal.png') }}" alt="PayPal" class="h-10">
                                        <span class="text-gray-700 font-semibold">PayPal</span>
                                    </label>
                                </div>
                            </div>

                            <button type="button"
                                    class="w-full bg-[#f24c21] hover:bg-black text-white px-6 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-3">
                                <i class="fas fa-lock text-lg"></i>
                                <span>Payer en Ligne</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- PAIEMENT MOBILE MONEY --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-mobile-alt text-[#f24c21] text-2xl"></i>
                        <h2 class="text-2xl font-bold text-gray-800">Paiement Mobile Money</h2>
                    </div>

                    <form action="{{ route('auditeur.versement.mobile.money') }}" method="POST" enctype="multipart/form-data" id="formMobileMoney">
                        @csrf
                        <div class="space-y-6">

                            {{-- Montant --}}
                            <div>
                                <label for="montant_mobile" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-dollar-sign text-[#f24c21] mr-2"></i>Montant (FCFA)
                                </label>
                                <input type="number"
                                       id="montant_mobile"
                                       name="montant"
                                       value="{{ old('montant') }}"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#f24c21] focus:ring-2 focus:ring-[#f24c21]/20 transition-all @error('montant') border-[#f24c21] @enderror"
                                       placeholder="Entrez le montant à payer"
                                       required>
                                @error('montant')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Opérateur --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-signal text-[#f24c21] mr-2"></i>Choisissez votre opérateur
                                </label>
                                <div class="grid grid-cols-2 gap-4">
                                    @php
                                        $operateurs = [
                                            'orange' => 'Orange Money',
                                            'mtn' => 'MTN MoMo',
                                            'moov' => 'Moov Money',
                                            'wave' => 'Wave'
                                        ];
                                        $logos = [
                                            'orange' => 'assets/logos/orange_money.png',
                                            'mtn' => 'assets/logos/mtn_money.jpg',
                                            'moov' => 'assets/logos/moov_money.webp',
                                            'wave' => 'assets/logos/wave_money.webp'
                                        ];
                                    @endphp
                                    @foreach($operateurs as $key => $label)
                                    <label class="cursor-pointer group">
                                        <input type="radio" name="operateur" value="{{ $key }}" class="hidden" required {{ old('operateur') == $key ? 'checked' : '' }}>
                                        <div class="operateur-card relative bg-white border-2 border-gray-300 rounded-xl p-4 shadow-sm hover:shadow-md transition-all">
                                            <div class="flex flex-col items-center gap-3">
                                                <img src="{{ asset($logos[$key]) }}" alt="{{ $label }}" class="h-12 w-auto object-contain">
                                                <span class="text-sm font-semibold text-gray-700">{{ $label }}</span>
                                            </div>
                                            <div class="check-circle absolute top-2 right-2 w-5 h-5 rounded-full border-2 border-gray-300 flex items-center justify-center transition-all">
                                                <i class="fas fa-check text-white text-xs hidden"></i>
                                            </div>
                                        </div>
                                    </label>
                                    @endforeach
                                </div>
                                @error('operateur')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Téléphone --}}
                            <div>
                                <label for="telephone_mobile" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-phone text-[#f24c21] mr-2"></i>Numéro de téléphone
                                </label>
                                <input type="tel"
                                       id="telephone_mobile"
                                       name="telephone"
                                       value="{{ old('telephone') }}"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#db6344] focus:ring-2 focus:ring-[#db6344]/20 transition-all @error('telephone') border-red-500 @enderror"
                                       placeholder="Ex: 07 XX XX XX XX"
                                       pattern="[0-9]{10}"
                                       required>
                                @error('telephone')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Référence transaction --}}
                            <div>
                                <label for="reference_mobile" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-hashtag text-[#f24c21] mr-2"></i>Référence de Transaction
                                </label>
                                <input type="text"
                                       id="reference_mobile"
                                       name="reference"
                                       value="{{ old('reference') }}"
                                       class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#db6344] focus:ring-2 focus:ring-[#db6344]/20 transition-all @error('reference') border-red-500 @enderror"
                                       placeholder="Ex: MP240108.1234.A12345"
                                       required>
                                @error('reference')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Upload du reçu --}}
                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-receipt text-[#f24c21] mr-2"></i>Reçu / Capture de Transaction
                                </label>

                                <div class="relative">
                                    <div class="uploadBox border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-[#f24c21] transition-all cursor-pointer bg-gray-50">
                                        <i class="fas fa-cloud-upload-alt text-[#f24c21] text-5xl mb-3"></i>
                                        <p class="text-gray-600 font-medium uploadText">Cliquez pour télécharger votre reçu</p>
                                        <p class="text-xs text-gray-500 mt-2">Formats acceptés : JPG, JPEG, PNG, PDF (max 5 Mo)</p>
                                    </div>

                                    <input type="file"
                                           name="recu"
                                           class="fileInput absolute inset-0 opacity-0 cursor-pointer"
                                           accept="image/*,.pdf"
                                           required>

                                    <img class="preview hidden mt-4 w-full max-h-64 object-contain rounded-xl border-2 border-orange-200" alt="Aperçu" />

                                    <button type="button"
                                            class="deleteBtn hidden absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg shadow-lg transition-all">
                                        <i class="fas fa-times mr-1"></i>Supprimer
                                    </button>
                                </div>

                                @error('recu')
                                <p class="text-red-600 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                    class="w-full bg-[#f24c21] hover:bg-black text-white px-6 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-3">
                                <i class="fas fa-check-circle text-lg"></i>
                                <span>Valider le Paiement</span>
                            </button>

                        </div>
                    </form>
                </div>

                {{-- PAIEMENT À LA BANQUE --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <div class="flex items-center gap-3 mb-6">
                        <i class="fas fa-university text-[#f24c21] text-2xl"></i>
                        <h2 class="text-2xl font-bold text-gray-800">Paiement à la Banque</h2>
                    </div>

                    <form action="{{ route('auditeur.versement.virement') }}" method="POST" enctype="multipart/form-data" id="formVirement">
                        @csrf
                        <div class="space-y-6">
                            <div class="grid md:grid-cols-2 gap-6">
                                <div>
                                    <label for="montant_bank" class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-dollar-sign text-[#f24c21] mr-2"></i>Montant (FCFA)
                                    </label>
                                    <input type="number"
                                           id="montant_bank"
                                           name="montant"
                                           value="{{ old('montant') }}"
                                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#db6344] focus:ring-2 focus:ring-[#db6344]/20 transition-all"
                                           placeholder="Montant versé"
                                           required>
                                </div>

                                <div>
                                    <label for="bordereau" class="block text-sm font-semibold text-gray-700 mb-2">
                                        <i class="fas fa-file-invoice text-[#f24c21] mr-2"></i>N° Bordereau
                                    </label>
                                    <input type="text"
                                           id="bordereau"
                                           name="bordereau"
                                           value="{{ old('bordereau') }}"
                                           class="w-full px-4 py-3 border-2 border-gray-300 rounded-xl focus:outline-none focus:border-[#db6344] focus:ring-2 focus:ring-[#db6344]/20 transition-all"
                                           placeholder="Numéro du bordereau"
                                           required>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-3">
                                    <i class="fas fa-receipt text-[#db6344] mr-2"></i>Reçu de Paiement
                                </label>
                                <div class="relative">
                                    <div class="uploadBox border-2 border-dashed border-gray-300 rounded-xl p-8 text-center hover:border-[#f24c21] transition-all cursor-pointer bg-orange-50">
                                        <i class="fas fa-cloud-upload-alt text-[#f24c21] text-5xl mb-3"></i>
                                        <p class="text-gray-600 font-medium uploadText">Cliquez pour télécharger votre reçu</p>
                                        <p class="text-xs text-gray-500 mt-2">Formats acceptés : JPG, PNG, PDF (max 5 Mo)</p>
                                    </div>
                                    <input type="file"
                                           name="recu"
                                           class="fileInput absolute inset-0 opacity-0 cursor-pointer"
                                           accept="image/*,.pdf"
                                           required>
                                    <img class="preview hidden mt-4 w-full max-h-64 object-contain rounded-xl border-2 border-orange-200" alt="Aperçu" />
                                    <button type="button"
                                            class="deleteBtn hidden absolute -top-2 -right-2 bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg shadow-lg transition-all">
                                        <i class="fas fa-times mr-1"></i>Supprimer
                                    </button>
                                </div>
                            </div>

                            <button type="submit"
                                    class="w-full bg-[#f24c21] hover:bg-black text-white px-6 py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all duration-200 flex items-center justify-center gap-3">
                                <i class="fas fa-check-circle text-lg"></i>
                                <span>Enregistrer le Versement</span>
                            </button>
                        </div>
                    </form>
                </div>

            </div>

            {{-- ========================================
                SIDEBAR PROFIL
            ======================================== --}}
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

                {{-- ACTIONS --}}
                <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-cog text-[#db6344]"></i>
                        Actions Rapides
                    </h4>
                    <div class="space-y-3">
                        <a href="{{ route('auditeur.profil') }}"
                           class="flex items-center gap-3 px-4 py-3 bg-[#f24c21] hover:bg-black text-white rounded-lg hover:shadow-lg transition-all">
                            <i class="fas fa-user-edit"></i>
                            <span class="font-medium">Modifier Mon Profil</span>
                        </a>
                      
                    </div>
                </div>
            </div>

        </div>

        {{-- ========================================
            SECTION RÉCAPITULATIF ET HISTORIQUE
        ======================================== --}}
        <div class="mt-8 space-y-6">

            {{-- RÉCAPITULATIF DES PAIEMENTS --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="bg-[#f24c21] px-6 py-4">
                    <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-chart-pie"></i>
                        Récapitulatif de vos paiements
                    </h2>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        {{-- Total Attendu --}}
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex items-center justify-between mb-3">
                                <div class="w-12 h-12 bg-black rounded-full flex items-center justify-center">
                                    <i class="fas fa-calendar-check text-white text-xl"></i>
                                </div>
                                <span class="text-xs font-bold text-gray-700 uppercase tracking-wider">Échéances échues</span>
                            </div>
                            <p class="text-3xl font-bold text-gray-900">
                                {{ number_format($totalAttendu, 0, ',', ' ') }} <span class="text-lg">FCFA</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-2">Montant total à payer à ce jour</p>
                        </div>

                        {{-- Total Payé --}}
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex items-center justify-between mb-3">
                                <div class="w-12 h-12 bg-[#f24c21] rounded-full flex items-center justify-center">
                                    <i class="fas fa-check-circle text-white text-xl"></i>
                                </div>
                                <span class="text-xs font-bold text-[#f24c21] uppercase tracking-wider">Paiements validés</span>
                            </div>
                            <p class="text-3xl font-bold text-[#f24c21]">
                                {{ number_format($totalPaye, 0, ',', ' ') }} <span class="text-lg">FCFA</span>
                            </p>
                            <p class="text-xs text-gray-500 mt-2">Montant total payé et validé</p>
                        </div>

                        {{-- Statut --}}
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <div class="flex items-center justify-between mb-3">
                                <div class="w-12 h-12 {{ $statutPaiement == 'À jour' ? 'bg-[#f24c21]' : 'bg-black' }} rounded-full flex items-center justify-center">
                                    <i class="fas {{ $statutPaiement == 'À jour' ? 'fa-thumbs-up' : 'fa-exclamation-triangle' }} text-white text-xl"></i>
                                </div>
                                <span class="text-xs font-bold {{ $statutPaiement == 'À jour' ? 'text-[#f24c21]' : 'text-black' }} uppercase tracking-wider">Votre situation</span>
                            </div>
                            <p class="text-3xl font-bold {{ $statutPaiement == 'À jour' ? 'text-gray-800' : 'text-black' }}">
                                {{ $statutPaiement }}
                            </p>
                            @if($statutPaiement == 'En retard')
                                <p class="text-xs {{ $statutPaiement == 'À jour' ? 'text-[#f24c21]' : 'text-gray-600' }} mt-2">
                                    Reste à payer: {{ number_format($totalAttendu - $totalPaye, 0, ',', ' ') }} FCFA
                                </p>
                            @else
                                <p class="text-xs text-[#f24c21] mt-2">Vos paiements sont à jour</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- HISTORIQUE DES VERSEMENTS --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="bg-[#f24c21] px-6 py-4">
                    <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                        <i class="fas fa-history"></i>
                        Historique de vos versements
                    </h2>
                </div>

                @if($versements->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Date</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Type</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Montant</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Détails</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Statut</th>
                                    <th class="px-6 py-3 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Remarques</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($versements as $versement)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                            #{{ $versement->id }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            {{ $versement->created_at->format('d/m/Y H:i') }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($versement->type_paiement == 'mobile_money')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-[#f24c21] text-white">
                                                    <i class="fas fa-mobile-alt mr-1"></i>Mobile Money
                                                </span>
                                            @elseif($versement->type_paiement == 'virement')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-black text-white">
                                                    <i class="fas fa-university mr-1"></i>Virement
                                                </span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                    <i class="fas fa-credit-card mr-1"></i>Carte
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm font-bold text-gray-900">
                                            {{ number_format($versement->montant, 0, ',', ' ') }} FCFA
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-600">
                                            @if($versement->type_paiement == 'mobile_money')
                                                <div class="space-y-1">
                                                    <div><span class="font-semibold">Op:</span> {{ ucfirst($versement->operateur) }}</div>
                                                    <div><span class="font-semibold">Tél:</span> {{ $versement->telephone }}</div>
                                                    <div><span class="font-semibold">Réf:</span> {{ $versement->reference_transaction }}</div>
                                                </div>
                                                <div class="space-y-1">
                                                    @if ($versement->recu_path)
                                                        <a href="{{ asset('recus_versements/' . basename($versement->recu_path)) }}"
                                                        target="_blank"
                                                        class="text-[#b31c79] hover:underline flex items-center gap-1">
                                                            <i class="fas fa-file-pdf"></i>
                                                            <span>Voir reçu</span>
                                                        </a>
                                                    @endif
                                                </div>

                                            @elseif($versement->type_paiement == 'virement')
                                                <div class="space-y-1">
                                                    <div><span class="font-semibold">Bordereau:</span> {{ $versement->bordereau }}</div>
                                                    @if ($versement->recu_path)
                                                        <a href="{{ asset('recus_versements/' . basename($versement->recu_path)) }}"
                                                        target="_blank"
                                                        class="text-[#b31c79] hover:underline flex items-center gap-1">
                                                            <i class="fas fa-file-pdf"></i>
                                                            <span>Voir reçu</span>
                                                        </a>
                                                    @endif
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $versement->statut_badge }}">
                                                @if($versement->statut == 'en_attente')
                                                    <i class="fas fa-clock mr-1"></i>
                                                @elseif($versement->statut == 'valide')
                                                    <i class="fas fa-check-circle mr-1"></i>
                                                @else
                                                    <i class="fas fa-times-circle mr-1"></i>
                                                @endif
                                                {{ $versement->statut_format }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-xs text-gray-600">
                                            @if($versement->remarques)
                                                <p class="max-w-xs truncate" title="{{ $versement->remarques }}">
                                                    {{ $versement->remarques }}
                                                </p>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <div class="flex flex-col items-center justify-center text-gray-400">
                            <i class="fas fa-inbox text-6xl mb-4"></i>
                            <p class="text-lg font-medium text-gray-600">Aucun versement enregistré</p>
                            <p class="text-sm text-gray-500 mt-2">Vos paiements apparaîtront ici une fois effectués</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>

{{-- ========================================
    STYLES PERSONNALISÉS
======================================== --}}
<style>
    /* Animation pour les cartes d'opérateurs */
    .operateur-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .operateur-card:hover {
        transform: translateY(-4px);
    }

    .operateur-card.selected {
        transform: scale(1.02);
    }

    /* Animation du cercle de validation */
    .check-circle {
        transition: all 0.3s ease-in-out;
    }
</style>

{{-- ========================================
    JAVASCRIPT UNIFIÉ
======================================== --}}
<script>
document.addEventListener('DOMContentLoaded', function() {

    // ========================================
    // GESTION DE L'UPLOAD DE FICHIERS
    // ========================================

    /**
     * Initialise l'upload de fichier pour un formulaire
     * @param {string} formId - ID du formulaire
     */
    function initFileUpload(formId) {
        const form = document.getElementById(formId);
        if (!form) return;

        const fileInput = form.querySelector('.fileInput');
        const uploadBox = form.querySelector('.uploadBox');
        const uploadText = form.querySelector('.uploadText');
        const preview = form.querySelector('.preview');
        const deleteBtn = form.querySelector('.deleteBtn');

        if (!fileInput) return;

        // Gestion du changement de fichier
        fileInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            // Mise à jour du texte
            uploadText.textContent = file.name;

            // Prévisualisation pour les images
            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            } else {
                preview.classList.add('hidden');
            }

            // Afficher le bouton supprimer
            deleteBtn.classList.remove('hidden');
        });

        // Gestion de la suppression
        deleteBtn.addEventListener('click', function() {
            fileInput.value = '';
            preview.src = '';
            preview.classList.add('hidden');
            uploadText.textContent = 'Cliquez pour télécharger votre reçu';
            deleteBtn.classList.add('hidden');
        });
    }

    // Initialiser l'upload pour les deux formulaires
    initFileUpload('formMobileMoney');
    initFileUpload('formVirement');


    // ========================================
    // SÉLECTION DES OPÉRATEURS MOBILE MONEY
    // ========================================

    const operateurRadios = document.querySelectorAll('input[name="operateur"]');

    // Configuration des couleurs par opérateur
    const operateurColors = {
        orange: { border: 'border-[#f24c21]', bg: 'bg-gray-50', circle: 'bg-[#f24c21]' },
        mtn: { border: 'border-[#f24c21]', bg: 'bg-gray-50', circle: 'bg-[#f24c21]' },
        moov: { border: 'border-[#f24c21]', bg: 'bg-gray-50', circle: 'bg-[#f24c21]' },
        wave: { border: 'border-[#f24c21]', bg: 'bg-gray-50', circle: 'bg-[#f24c21]' }
    };

    /**
     * Réinitialise les styles de tous les opérateurs
     */
    function resetAllOperateurs() {
        operateurRadios.forEach(radio => {
            const card = radio.closest('label').querySelector('.operateur-card');
            const checkCircle = card.querySelector('.check-circle');
            const checkIcon = card.querySelector('.fa-check');

            // Retirer toutes les classes de couleur
            card.classList.remove('selected');
            Object.values(operateurColors).forEach(colors => {
                card.classList.remove(colors.border, colors.bg);
                checkCircle.classList.remove(colors.border, colors.circle);
            });

            // Remettre les classes par défaut
            card.classList.add('border-gray-300');
            checkCircle.classList.add('border-gray-300');

            // Cacher l'icône de validation
            checkIcon.classList.add('hidden');
        });
    }

    /**
     * Applique le style à l'opérateur sélectionné
     * @param {HTMLElement} radio - L'input radio sélectionné
     */
    function selectOperateur(radio) {
        const card = radio.closest('label').querySelector('.operateur-card');
        const checkCircle = card.querySelector('.check-circle');
        const checkIcon = card.querySelector('.fa-check');
        const operateur = radio.value;
        const colors = operateurColors[operateur];

        if (!colors) return;

        // Retirer la classe par défaut
        card.classList.remove('border-gray-300');

        // Ajouter les classes de l'opérateur
        card.classList.add('selected', colors.border, colors.bg);

        checkCircle.classList.remove('border-gray-300');
        checkCircle.classList.add(colors.border, colors.circle);

        // Afficher l'icône de validation
        checkIcon.classList.remove('hidden');
    }

    // Écouter les changements de sélection
    operateurRadios.forEach(radio => {
        radio.addEventListener('change', function() {
            resetAllOperateurs();
            selectOperateur(this);
        });

        // Appliquer le style initial si déjà sélectionné
        if (radio.checked) {
            selectOperateur(radio);
        }
    });


    // ========================================
    // VALIDATION DES FORMULAIRES
    // ========================================

    /**
     * Valide un formulaire avant soumission
     * @param {string} formId - ID du formulaire
     */
    function initFormValidation(formId) {
        const form = document.getElementById(formId);
        if (!form) return;

        form.addEventListener('submit', function(e) {
            const fileInput = form.querySelector('.fileInput');

            // Vérifier si un fichier est requis et présent
            if (fileInput && fileInput.hasAttribute('required') && !fileInput.files.length) {
                e.preventDefault();
                alert('Veuillez sélectionner un fichier avant de soumettre le formulaire.');
                return false;
            }
        });
    }

    // Activer la validation pour les formulaires
    initFormValidation('formMobileMoney');
    initFormValidation('formVirement');

});
</script>

@endsection
