@extends('dashboard.layouts.dashboard')

@section('title', 'Ajouter un Auditeur')

@section('content')
<div class="flex-1 overflow-y-auto p-8">
    <!-- Header avec gradient -->
    <div class="bg-gradient-to-r from-[#b31c79] via-[#9c1863] to-[#b31c79] rounded-2xl shadow-2xl p-8 mb-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-white mb-2">
                    <i class="fas fa-user-plus mr-3"></i>Gestion des Auditeurs
                </h1>
                <p class="text-white/80">Ajouter et gérer les auditeurs</p>
            </div>
            <div class="bg-white/20 backdrop-blur-sm rounded-xl px-6 py-3">
                <p class="text-white text-sm font-medium">Total Auditeurs</p>
                <p class="text-white text-2xl font-bold">{{ $totalAuditeurs ?? 0 }}</p>
            </div>
        </div>
    </div>

    <!-- Messages de succès/erreur -->
    @if(session('success'))
        <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-lg">
            <div class="flex items-center">
                <i class="fas fa-check-circle text-green-500 mr-3"></i>
                <p class="text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
            <div class="flex items-center">
                <i class="fas fa-exclamation-circle text-red-500 mr-3"></i>
                <p class="text-red-700 font-medium">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-lg">
            <div class="flex items-start">
                <i class="fas fa-exclamation-triangle text-red-500 mr-3 mt-1"></i>
                <div>
                    <p class="text-red-700 font-medium mb-2">Erreurs de validation :</p>
                    <ul class="list-disc list-inside text-red-600 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Formulaire d'ajout -->
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-6">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-blue-500 to-blue-600 flex items-center justify-center mr-3">
                <i class="fas fa-user-plus text-white"></i>
            </div>
            Ajouter un nouvel auditeur
        </h2>

        <form action="{{ route('auditeur.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8" id="auditeurForm">
            @csrf

            <!-- Section 1: Informations Générales -->
            <div class="border-l-4 border-[#b31c79] pl-4">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    <i class="fas fa-info-circle mr-2 text-[#b31c79]"></i>Informations Générales
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Photo -->
                    <div class="md:col-span-2 lg:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Photo d'identité <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="photo" id="photo" accept="image/jpeg,image/jpg" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#b31c79] file:text-white hover:file:bg-[#9c1863]">
                        <p class="text-xs text-gray-500 mt-1">Format: JPEG, 35x45mm, max 1Mo</p>
                    </div>

                    <!-- Type d'inscription -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Type d'inscription <span class="text-red-500">*</span>
                        </label>
                        <select name="genre_dossier" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300">
                            <option value="">Sélectionner</option>
                            <option value="Direct" {{ old('genre_dossier') == 'Direct' ? 'selected' : '' }}>Direct</option>
                            <option value="VAP" {{ old('genre_dossier') == 'VAP' ? 'selected' : '' }}>VAP</option>
                        </select>
                    </div>

                    <!-- Matricule -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Matricule <span class="text-gray-400 text-xs">(Auto-généré)</span>
                        </label>
                        <input type="text" name="Matricule" value="{{ old('Matricule', 'AUD-' . time()) }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl bg-gray-50 cursor-not-allowed"
                               readonly>
                    </div>
                </div>

                <!-- Centre de séminaire -->
                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        Centre de séminaire <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-3">
                        @php
                            $centres = ['Abidjan', 'Abuja', 'Accra', 'Bamako', 'Banjul', 'Bissao', 'Conakry', 'Cotonou', 'Dakar', 'Freetown', 'Lomé', 'Monrovia', 'Niamey', 'Nouakchott', 'Ouagadougou', 'Praia'];
                        @endphp
                        @foreach($centres as $centre)
                            <label class="flex items-center cursor-pointer p-3 border-2 border-gray-200 rounded-lg hover:border-[#b31c79] hover:bg-[#b31c79]/5 transition duration-200">
                                <input type="radio" name="centre_seminaire" value="{{ $centre }}"
                                       {{ old('centre_seminaire') == $centre ? 'checked' : '' }}
                                       class="text-[#b31c79] focus:ring-[#b31c79] mr-2">
                                <span class="text-sm">{{ $centre }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Section 2: Identité et Naissance -->
            <div class="border-l-4 border-blue-500 pl-4">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    <i class="fas fa-id-card mr-2 text-blue-500"></i>Identité et Naissance
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Genre -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Genre <span class="text-red-500">*</span>
                        </label>
                        <select name="genre" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300">
                            <option value="">Sélectionner</option>
                            <option value="M" {{ old('genre') == 'M' ? 'selected' : '' }}>Monsieur</option>
                            <option value="F" {{ old('genre') == 'F' ? 'selected' : '' }}>Madame</option>
                        </select>
                    </div>

                    <!-- Nom -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nom <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="nom" value="{{ old('nom') }}" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Nom de famille">
                    </div>

                    <!-- Prénoms -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Prénoms <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="prenoms" value="{{ old('prenoms') }}" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Prénoms">
                    </div>

                    <!-- Date de naissance -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Date de naissance <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="date_naissance" value="{{ old('date_naissance') }}" required max="{{ date('Y-m-d') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300">
                    </div>

                    <!-- Ville de naissance -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Ville de naissance <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="ville_naissance" value="{{ old('ville_naissance') }}" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Ville de naissance">
                    </div>

                    <!-- Pays de naissance -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pays de naissance <span class="text-red-500">*</span>
                        </label>
                        <select name="pays_naissance" id="pays_naissance" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300">
                            <option value="">Sélectionner un pays</option>
                            <option value="Côte d'Ivoire" {{ old('pays_naissance') == "Côte d'Ivoire" ? 'selected' : '' }}>🇨🇮 Côte d'Ivoire</option>
                            <option value="France" {{ old('pays_naissance') == 'France' ? 'selected' : '' }}>🇫🇷 France</option>
                            <option value="Sénégal" {{ old('pays_naissance') == 'Sénégal' ? 'selected' : '' }}>🇸🇳 Sénégal</option>
                            <option value="Mali" {{ old('pays_naissance') == 'Mali' ? 'selected' : '' }}>🇲🇱 Mali</option>
                            <option value="Burkina Faso" {{ old('pays_naissance') == 'Burkina Faso' ? 'selected' : '' }}>🇧🇫 Burkina Faso</option>
                            <option value="Bénin" {{ old('pays_naissance') == 'Bénin' ? 'selected' : '' }}>🇧🇯 Bénin</option>
                            <option value="Togo" {{ old('pays_naissance') == 'Togo' ? 'selected' : '' }}>🇹🇬 Togo</option>
                            <option value="Niger" {{ old('pays_naissance') == 'Niger' ? 'selected' : '' }}>🇳🇪 Niger</option>
                            <option value="Guinée" {{ old('pays_naissance') == 'Guinée' ? 'selected' : '' }}>🇬🇳 Guinée</option>
                            <option value="Cameroun" {{ old('pays_naissance') == 'Cameroun' ? 'selected' : '' }}>🇨🇲 Cameroun</option>
                            <option value="Gabon" {{ old('pays_naissance') == 'Gabon' ? 'selected' : '' }}>🇬🇦 Gabon</option>
                            <option value="Congo" {{ old('pays_naissance') == 'Congo' ? 'selected' : '' }}>🇨🇬 Congo</option>
                            <option value="RDC" {{ old('pays_naissance') == 'RDC' ? 'selected' : '' }}>🇨🇩 RDC</option>
                            <option value="Madagascar" {{ old('pays_naissance') == 'Madagascar' ? 'selected' : '' }}>🇲🇬 Madagascar</option>
                            <option value="Belgique" {{ old('pays_naissance') == 'Belgique' ? 'selected' : '' }}>🇧🇪 Belgique</option>
                            <option value="Suisse" {{ old('pays_naissance') == 'Suisse' ? 'selected' : '' }}>🇨🇭 Suisse</option>
                            <option value="Canada" {{ old('pays_naissance') == 'Canada' ? 'selected' : '' }}>🇨🇦 Canada</option>
                            <option value="États-Unis" {{ old('pays_naissance') == 'États-Unis' ? 'selected' : '' }}>🇺🇸 États-Unis</option>
                            <option value="Maroc" {{ old('pays_naissance') == 'Maroc' ? 'selected' : '' }}>🇲🇦 Maroc</option>
                            <option value="Tunisie" {{ old('pays_naissance') == 'Tunisie' ? 'selected' : '' }}>🇹🇳 Tunisie</option>
                            <option value="Algérie" {{ old('pays_naissance') == 'Algérie' ? 'selected' : '' }}>🇩🇿 Algérie</option>
                        </select>
                    </div>

                    <!-- Nationalité -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nationalité <span class="text-red-500">*</span>
                        </label>
                        <select name="nationalite" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300">
                            <option value="">Sélectionner</option>
                            <option value="Ivoirienne" {{ old('nationalite') == 'Ivoirienne' ? 'selected' : '' }}>Ivoirienne</option>
                            <option value="Française" {{ old('nationalite') == 'Française' ? 'selected' : '' }}>Française</option>
                            <option value="Sénégalaise" {{ old('nationalite') == 'Sénégalaise' ? 'selected' : '' }}>Sénégalaise</option>
                            <option value="Malienne" {{ old('nationalite') == 'Malienne' ? 'selected' : '' }}>Malienne</option>
                            <option value="Burkinabè" {{ old('nationalite') == 'Burkinabè' ? 'selected' : '' }}>Burkinabè</option>
                            <option value="Béninoise" {{ old('nationalite') == 'Béninoise' ? 'selected' : '' }}>Béninoise</option>
                            <option value="Togolaise" {{ old('nationalite') == 'Togolaise' ? 'selected' : '' }}>Togolaise</option>
                            <option value="Nigérienne" {{ old('nationalite') == 'Nigérienne' ? 'selected' : '' }}>Nigérienne</option>
                            <option value="Guinéenne" {{ old('nationalite') == 'Guinéenne' ? 'selected' : '' }}>Guinéenne</option>
                            <option value="Camerounaise" {{ old('nationalite') == 'Camerounaise' ? 'selected' : '' }}>Camerounaise</option>
                            <option value="Gabonaise" {{ old('nationalite') == 'Gabonaise' ? 'selected' : '' }}>Gabonaise</option>
                            <option value="Congolaise" {{ old('nationalite') == 'Congolaise' ? 'selected' : '' }}>Congolaise</option>
                            <option value="Belge" {{ old('nationalite') == 'Belge' ? 'selected' : '' }}>Belge</option>
                            <option value="Suisse" {{ old('nationalite') == 'Suisse' ? 'selected' : '' }}>Suisse</option>
                            <option value="Canadienne" {{ old('nationalite') == 'Canadienne' ? 'selected' : '' }}>Canadienne</option>
                            <option value="Américaine" {{ old('nationalite') == 'Américaine' ? 'selected' : '' }}>Américaine</option>
                            <option value="Marocaine" {{ old('nationalite') == 'Marocaine' ? 'selected' : '' }}>Marocaine</option>
                            <option value="Tunisienne" {{ old('nationalite') == 'Tunisienne' ? 'selected' : '' }}>Tunisienne</option>
                            <option value="Algérienne" {{ old('nationalite') == 'Algérienne' ? 'selected' : '' }}>Algérienne</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Section 3: Résidence et Contact -->
            <div class="border-l-4 border-green-500 pl-4">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    <i class="fas fa-map-marker-alt mr-2 text-green-500"></i>Résidence et Contact
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Pays de résidence -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Pays de résidence <span class="text-red-500">*</span>
                        </label>
                        <select name="pays_residence" id="pays_residence" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300">
                            <option value="">Sélectionner un pays</option>
                            <option value="Côte d'Ivoire" {{ old('pays_residence') == "Côte d'Ivoire" ? 'selected' : '' }}>🇨🇮 Côte d'Ivoire</option>
                            <option value="France" {{ old('pays_residence') == 'France' ? 'selected' : '' }}>🇫🇷 France</option>
                            <option value="Sénégal" {{ old('pays_residence') == 'Sénégal' ? 'selected' : '' }}>🇸🇳 Sénégal</option>
                            <option value="Mali" {{ old('pays_residence') == 'Mali' ? 'selected' : '' }}>🇲🇱 Mali</option>
                            <option value="Burkina Faso" {{ old('pays_residence') == 'Burkina Faso' ? 'selected' : '' }}>🇧🇫 Burkina Faso</option>
                            <option value="Bénin" {{ old('pays_residence') == 'Bénin' ? 'selected' : '' }}>🇧🇯 Bénin</option>
                            <option value="Togo" {{ old('pays_residence') == 'Togo' ? 'selected' : '' }}>🇹🇬 Togo</option>
                            <option value="Niger" {{ old('pays_residence') == 'Niger' ? 'selected' : '' }}>🇳🇪 Niger</option>
                            <option value="Guinée" {{ old('pays_residence') == 'Guinée' ? 'selected' : '' }}>🇬🇳 Guinée</option>
                            <option value="Cameroun" {{ old('pays_residence') == 'Cameroun' ? 'selected' : '' }}>🇨🇲 Cameroun</option>
                            <option value="Gabon" {{ old('pays_residence') == 'Gabon' ? 'selected' : '' }}>🇬🇦 Gabon</option>
                            <option value="Congo" {{ old('pays_residence') == 'Congo' ? 'selected' : '' }}>🇨🇬 Congo</option>
                            <option value="RDC" {{ old('pays_residence') == 'RDC' ? 'selected' : '' }}>🇨🇩 RDC</option>
                            <option value="Madagascar" {{ old('pays_residence') == 'Madagascar' ? 'selected' : '' }}>🇲🇬 Madagascar</option>
                            <option value="Belgique" {{ old('pays_residence') == 'Belgique' ? 'selected' : '' }}>🇧🇪 Belgique</option>
                            <option value="Suisse" {{ old('pays_residence') == 'Suisse' ? 'selected' : '' }}>🇨🇭 Suisse</option>
                            <option value="Canada" {{ old('pays_residence') == 'Canada' ? 'selected' : '' }}>🇨🇦 Canada</option>
                            <option value="États-Unis" {{ old('pays_residence') == 'États-Unis' ? 'selected' : '' }}>🇺🇸 États-Unis</option>
                            <option value="Maroc" {{ old('pays_residence') == 'Maroc' ? 'selected' : '' }}>🇲🇦 Maroc</option>
                            <option value="Tunisie" {{ old('pays_residence') == 'Tunisie' ? 'selected' : '' }}>🇹🇳 Tunisie</option>
                            <option value="Algérie" {{ old('pays_residence') == 'Algérie' ? 'selected' : '' }}>🇩🇿 Algérie</option>
                        </select>
                    </div>

                    <!-- Ville de résidence -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Ville de résidence <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="ville_residence" value="{{ old('ville_residence') }}" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Ville de résidence">
                    </div>

                    <!-- Adresse complète -->
                    <div class="md:col-span-2 lg:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Adresse complète <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="adresse" value="{{ old('adresse') }}" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Adresse complète">
                    </div>

                    <!-- Email -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" name="mail" value="{{ old('mail') }}" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="email@exemple.com">
                    </div>

                    <!-- Indicatif téléphone -->
                    <div class="lg:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Indicatif <span class="text-red-500">*</span>
                        </label>
                        <select name="indicatif_pays" id="indicatif_pays" required
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300">
                            <option value="">Indicatif</option>
                            <option value="+225" {{ old('indicatif_pays') == '+225' ? 'selected' : '' }}>🇨🇮 +225</option>
                            <option value="+33" {{ old('indicatif_pays') == '+33' ? 'selected' : '' }}>🇫🇷 +33</option>
                            <option value="+221" {{ old('indicatif_pays') == '+221' ? 'selected' : '' }}>🇸🇳 +221</option>
                            <option value="+223" {{ old('indicatif_pays') == '+223' ? 'selected' : '' }}>🇲🇱 +223</option>
                            <option value="+226" {{ old('indicatif_pays') == '+226' ? 'selected' : '' }}>🇧🇫 +226</option>
                            <option value="+229" {{ old('indicatif_pays') == '+229' ? 'selected' : '' }}>🇧🇯 +229</option>
                            <option value="+228" {{ old('indicatif_pays') == '+228' ? 'selected' : '' }}>🇹🇬 +228</option>
                            <option value="+227" {{ old('indicatif_pays') == '+227' ? 'selected' : '' }}>🇳🇪 +227</option>
                            <option value="+224" {{ old('indicatif_pays') == '+224' ? 'selected' : '' }}>🇬🇳 +224</option>
                            <option value="+237" {{ old('indicatif_pays') == '+237' ? 'selected' : '' }}>🇨🇲 +237</option>
                            <option value="+241" {{ old('indicatif_pays') == '+241' ? 'selected' : '' }}>🇬🇦 +241</option>
                            <option value="+242" {{ old('indicatif_pays') == '+242' ? 'selected' : '' }}>🇨🇬 +242</option>
                            <option value="+243" {{ old('indicatif_pays') == '+243' ? 'selected' : '' }}>🇨🇩 +243</option>
                            <option value="+261" {{ old('indicatif_pays') == '+261' ? 'selected' : '' }}>🇲🇬 +261</option>
                            <option value="+32" {{ old('indicatif_pays') == '+32' ? 'selected' : '' }}>🇧🇪 +32</option>
                            <option value="+41" {{ old('indicatif_pays') == '+41' ? 'selected' : '' }}>🇨🇭 +41</option>
                            <option value="+1" {{ old('indicatif_pays') == '+1' ? 'selected' : '' }}>🇨🇦🇺🇸 +1</option>
                            <option value="+212" {{ old('indicatif_pays') == '+212' ? 'selected' : '' }}>🇲🇦 +212</option>
                            <option value="+216" {{ old('indicatif_pays') == '+216' ? 'selected' : '' }}>🇹🇳 +216</option>
                            <option value="+213" {{ old('indicatif_pays') == '+213' ? 'selected' : '' }}>🇩🇿 +213</option>
                        </select>
                    </div>

                    <!-- Téléphone -->
                    <div class="lg:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Téléphone <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="contact_tel" value="{{ old('contact_tel') }}" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Numéro de téléphone">
                    </div>

                    <!-- Indicatif WhatsApp -->
                    <div class="lg:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Indicatif WhatsApp
                        </label>
                        <select name="indicatif_whatsapp" id="indicatif_whatsapp"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300">
                            <option value="">Indicatif</option>
                            <option value="+225" {{ old('indicatif_whatsapp') == '+225' ? 'selected' : '' }}>🇨🇮 +225</option>
                            <option value="+33" {{ old('indicatif_whatsapp') == '+33' ? 'selected' : '' }}>🇫🇷 +33</option>
                            <option value="+221" {{ old('indicatif_whatsapp') == '+221' ? 'selected' : '' }}>🇸🇳 +221</option>
                            <option value="+223" {{ old('indicatif_whatsapp') == '+223' ? 'selected' : '' }}>🇲🇱 +223</option>
                            <option value="+226" {{ old('indicatif_whatsapp') == '+226' ? 'selected' : '' }}>🇧🇫 +226</option>
                            <option value="+229" {{ old('indicatif_whatsapp') == '+229' ? 'selected' : '' }}>🇧🇯 +229</option>
                            <option value="+228" {{ old('indicatif_whatsapp') == '+228' ? 'selected' : '' }}>🇹🇬 +228</option>
                            <option value="+227" {{ old('indicatif_whatsapp') == '+227' ? 'selected' : '' }}>🇳🇪 +227</option>
                            <option value="+224" {{ old('indicatif_whatsapp') == '+224' ? 'selected' : '' }}>🇬🇳 +224</option>
                            <option value="+237" {{ old('indicatif_whatsapp') == '+237' ? 'selected' : '' }}>🇨🇲 +237</option>
                            <option value="+241" {{ old('indicatif_whatsapp') == '+241' ? 'selected' : '' }}>🇬🇦 +241</option>
                            <option value="+242" {{ old('indicatif_whatsapp') == '+242' ? 'selected' : '' }}>🇨🇬 +242</option>
                            <option value="+243" {{ old('indicatif_whatsapp') == '+243' ? 'selected' : '' }}>🇨🇩 +243</option>
                            <option value="+261" {{ old('indicatif_whatsapp') == '+261' ? 'selected' : '' }}>🇲🇬 +261</option>
                            <option value="+32" {{ old('indicatif_whatsapp') == '+32' ? 'selected' : '' }}>🇧🇪 +32</option>
                            <option value="+41" {{ old('indicatif_whatsapp') == '+41' ? 'selected' : '' }}>🇨🇭 +41</option>
                            <option value="+1" {{ old('indicatif_whatsapp') == '+1' ? 'selected' : '' }}>🇨🇦🇺🇸 +1</option>
                            <option value="+212" {{ old('indicatif_whatsapp') == '+212' ? 'selected' : '' }}>🇲🇦 +212</option>
                            <option value="+216" {{ old('indicatif_whatsapp') == '+216' ? 'selected' : '' }}>🇹🇳 +216</option>
                            <option value="+213" {{ old('indicatif_whatsapp') == '+213' ? 'selected' : '' }}>🇩🇿 +213</option>
                        </select>
                    </div>

                    <!-- Numéro WhatsApp -->
                    <div class="lg:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Numéro WhatsApp
                        </label>
                        <input type="tel" name="numero_whatsapp" value="{{ old('numero_whatsapp') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Numéro WhatsApp">
                    </div>

                    <!-- Centre (auto-calculé) -->
                    <input type="hidden" name="centre" id="centre" value="{{ old('centre') }}">
                </div>
            </div>

            <!-- Section 4: Sécurité -->
            <div class="border-l-4 border-red-500 pl-4">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    <i class="fas fa-lock mr-2 text-red-500"></i>Sécurité
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Mot de passe -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Mot de passe <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="mot_de_passe" id="mot_de_passe" required minlength="8"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                                   placeholder="Minimum 8 caractères">
                            <button type="button" onclick="togglePassword('mot_de_passe')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                <i class="fas fa-eye" id="mot_de_passe_icon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Confirmation mot de passe -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Confirmer le mot de passe <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" name="mot_de_passe_confirmation" id="mot_de_passe_confirmation" required minlength="8"
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                                   placeholder="Confirmer le mot de passe">
                            <button type="button" onclick="togglePassword('mot_de_passe_confirmation')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                <i class="fas fa-eye" id="mot_de_passe_confirmation_icon"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 5: Documents -->
            <div class="border-l-4 border-purple-500 pl-4">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    <i class="fas fa-file-upload mr-2 text-purple-500"></i>Documents Obligatoires
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Extrait de naissance -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Extrait de naissance <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="extrait" accept=".pdf,.jpg,.jpeg,.png" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#b31c79] file:text-white hover:file:bg-[#9c1863]">
                        <p class="text-xs text-gray-500 mt-1">Format: PDF, JPG, PNG - Max 2Mo</p>
                    </div>

                    <!-- Carte de nationalité -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Carte de nationalité <span class="text-red-500">*</span>
                        </label>
                        <input type="file" name="carte_nationalite" accept=".pdf,.jpg,.jpeg,.png" required
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-[#b31c79] file:text-white hover:file:bg-[#9c1863]">
                        <p class="text-xs text-gray-500 mt-1">Format: PDF, JPG, PNG - Max 2Mo</p>
                    </div>
                </div>
            </div>

            <!-- Section 6: Parcours Professionnel (Optionnel) -->
            <div class="border-l-4 border-orange-500 pl-4">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    <i class="fas fa-briefcase mr-2 text-orange-500"></i>Parcours Professionnel <span class="text-gray-400 text-sm">(Optionnel)</span>
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <!-- Nom employeur -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nom de l'employeur
                        </label>
                        <input type="text" name="nom_employeur" value="{{ old('nom_employeur') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Nom de l'employeur">
                    </div>

                    <!-- Fonction -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Fonction occupée
                        </label>
                        <input type="text" name="fonction" value="{{ old('fonction') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Fonction occupée">
                    </div>

                    <!-- Années d'expérience -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Années d'expérience
                        </label>
                        <select name="annees_experience"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300">
                            <option value="">Sélectionner</option>
                            @for($i = 0; $i <= 40; $i++)
                                <option value="{{ $i }}" {{ old('annees_experience') == $i ? 'selected' : '' }}>{{ $i }} {{ $i > 1 ? 'ans' : 'an' }}</option>
                            @endfor
                        </select>
                    </div>

                    <!-- Adresse employeur -->
                    <div class="md:col-span-2 lg:col-span-3">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Adresse de l'employeur
                        </label>
                        <input type="text" name="adresse_employeur" value="{{ old('adresse_employeur') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Adresse de l'employeur">
                    </div>

                    <!-- Email employeur -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Email de l'employeur
                        </label>
                        <input type="email" name="email_employeur" value="{{ old('email_employeur') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="email.employeur@exemple.com">
                    </div>

                    <!-- Indicatif bureau -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Indicatif bureau
                        </label>
                        <select name="indicatif_bureau"
                                class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300">
                            <option value="">Indicatif</option>
                            <option value="+225" {{ old('indicatif_bureau') == '+225' ? 'selected' : '' }}>+225</option>
                            <option value="+33" {{ old('indicatif_bureau') == '+33' ? 'selected' : '' }}>+33</option>
                            <option value="+221" {{ old('indicatif_bureau') == '+221' ? 'selected' : '' }}>+221</option>
                            <option value="+223" {{ old('indicatif_bureau') == '+223' ? 'selected' : '' }}>+223</option>
                            <option value="+226" {{ old('indicatif_bureau') == '+226' ? 'selected' : '' }}>+226</option>
                            <option value="+229" {{ old('indicatif_bureau') == '+229' ? 'selected' : '' }}>+229</option>
                            <option value="+228" {{ old('indicatif_bureau') == '+228' ? 'selected' : '' }}>+228</option>
                            <option value="+227" {{ old('indicatif_bureau') == '+227' ? 'selected' : '' }}>+227</option>
                            <option value="+224" {{ old('indicatif_bureau') == '+224' ? 'selected' : '' }}>+224</option>
                        </select>
                    </div>

                    <!-- Téléphone bureau -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Téléphone bureau
                        </label>
                        <input type="tel" name="tel_bureau" value="{{ old('tel_bureau') }}"
                               class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                               placeholder="Numéro de bureau">
                    </div>
                </div>
            </div>

            <!-- Section 7: Parcours Universitaire (Optionnel) -->
            <div class="border-l-4 border-indigo-500 pl-4">
                <h3 class="text-lg font-semibold text-gray-700 mb-4">
                    <i class="fas fa-graduation-cap mr-2 text-indigo-500"></i>Parcours Universitaire <span class="text-gray-400 text-sm">(Optionnel)</span>
                </h3>

                <div class="space-y-4">
                    <!-- Lettre de motivation -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Lettre de motivation
                        </label>
                        <textarea name="lettre_motivation" rows="5"
                                  class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-[#b31c79] focus:ring-2 focus:ring-[#b31c79]/20 transition duration-300"
                                  placeholder="Rédigez votre lettre de motivation...">{{ old('lettre_motivation') }}</textarea>
                    </div>

                    <!-- Validation candidature -->
                    <div class="flex items-center">
                        <input type="checkbox" name="validation_candidature" value="1" id="validation_candidature"
                               {{ old('validation_candidature') ? 'checked' : '' }}
                               class="w-5 h-5 text-[#b31c79] focus:ring-[#b31c79] border-gray-300 rounded">
                        <label for="validation_candidature" class="ml-3 text-sm font-medium text-gray-700">
                            Valider la demande de candidature
                        </label>
                    </div>
                </div>
            </div>

            <!-- Boutons d'action -->
            <div class="flex items-center justify-end gap-4 pt-6 border-t border-gray-200">
                <a href="{{ route('Accueil') }}"
                   class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-xl hover:bg-gray-300 transition duration-300">
                    <i class="fas fa-times mr-2"></i>Annuler
                </a>
                <button type="submit"
                        class="px-8 py-3 bg-gradient-to-r from-[#b31c79] to-[#9c1863] text-white font-semibold rounded-xl hover:shadow-lg transform hover:scale-105 transition duration-300">
                    <i class="fas fa-save mr-2"></i>Enregistrer l'auditeur
                </button>
            </div>
        </form>
    </div>

    <!-- Liste des auditeurs -->
    <div class="bg-white rounded-2xl shadow-lg p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 flex items-center">
            <div class="w-10 h-10 rounded-lg bg-gradient-to-br from-purple-500 to-purple-600 flex items-center justify-center mr-3">
                <i class="fas fa-users text-white"></i>
            </div>
            Liste des auditeurs
        </h2>

        <!-- Table Desktop -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="bg-gradient-to-r from-gray-50 to-gray-100 border-b-2 border-gray-200">
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Matricule</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Nom & Prénoms</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Email</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Contact</th>
                        <th class="px-6 py-4 text-left text-xs font-bold text-gray-700 uppercase tracking-wider">Genre</th>
                        <th class="px-6 py-4 text-center text-xs font-bold text-gray-700 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @forelse($auditeurs ?? [] as $auditeur)
                        <tr class="hover:bg-gray-50 transition duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-900">{{ $auditeur->Matricule }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($auditeur->photo)
                                        <img src="{{ asset($auditeur->photo) }}" alt="{{ $auditeur->nom }}"
                                             class="w-10 h-10 rounded-full mr-3 object-cover">
                                    @else
                                        <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#b31c79] to-[#9c1863] flex items-center justify-center text-white font-bold mr-3">
                                            {{ strtoupper(substr($auditeur->nom, 0, 1)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <div class="text-sm font-medium text-gray-900">{{ $auditeur->nom }} {{ $auditeur->prenoms }}</div>
                                        <div class="text-xs text-gray-500">{{ $auditeur->genre_dossier }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $auditeur->mail }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm text-gray-900">{{ $auditeur->contact_tel ?? 'N/A' }}</span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="px-2 py-1 text-xs font-semibold rounded-full
                                    {{ $auditeur->genre == 'M' ? 'bg-blue-100 text-blue-800' : ($auditeur->genre == 'F' ? 'bg-pink-100 text-pink-800' : 'bg-gray-100 text-gray-800') }}">
                                    {{ $auditeur->genre == 'M' ? 'Masculin' : ($auditeur->genre == 'F' ? 'Féminin' : 'Autre') }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <div class="flex items-center justify-center gap-2">
                                    <!-- Bouton Modifier -->
                                    <div class="relative group">
                                        <button onclick="editAuditeur({{ $auditeur->id_auditeur }})"
                                                class="bg-yellow-500 hover:bg-yellow-600 text-white p-2 rounded-lg transition duration-300 transform hover:scale-110">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </button>
                                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-1 bg-gray-900 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap pointer-events-none">
                                            Modifier
                                            <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-900"></div>
                                        </div>
                                    </div>

                                    <!-- Bouton Supprimer -->
                                    <div class="relative group">
                                        <form action="{{ route('auditeur.destroy', $auditeur->id_auditeur) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet auditeur ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-lg transition duration-300 transform hover:scale-110">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                        <div class="absolute bottom-full left-1/2 transform -translate-x-1/2 mb-2 px-3 py-1 bg-gray-900 text-white text-xs rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 whitespace-nowrap pointer-events-none">
                                            Supprimer
                                            <div class="absolute top-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-t-4 border-transparent border-t-gray-900"></div>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-8 text-center text-gray-500">
                                <i class="fas fa-inbox text-4xl mb-3 text-gray-300"></i>
                                <p class="text-lg">Aucun auditeur enregistré</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Cards Mobile -->
        <div class="md:hidden space-y-4">
            @forelse($auditeurs ?? [] as $auditeur)
                <div class="bg-gray-50 rounded-xl p-4 border-2 border-gray-200">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center">
                            @if($auditeur->photo)
                                <img src="{{ asset($auditeur->photo) }}" alt="{{ $auditeur->nom }}"
                                     class="w-12 h-12 rounded-full mr-3 object-cover">
                            @else
                                <div class="w-12 h-12 rounded-full bg-gradient-to-br from-[#b31c79] to-[#9c1863] flex items-center justify-center text-white font-bold mr-3">
                                    {{ strtoupper(substr($auditeur->nom, 0, 1)) }}
                                </div>
                            @endif
                            <div>
                                <p class="font-bold text-gray-900">{{ $auditeur->nom }} {{ $auditeur->prenoms }}</p>
                                <p class="text-xs text-gray-500">{{ $auditeur->Matricule }}</p>
                            </div>
                        </div>
                        <span class="px-2 py-1 text-xs font-semibold rounded-full
                            {{ $auditeur->genre == 'M' ? 'bg-blue-100 text-blue-800' : ($auditeur->genre == 'F' ? 'bg-pink-100 text-pink-800' : 'bg-gray-100 text-gray-800') }}">
                            {{ $auditeur->genre }}
                        </span>
                    </div>
                    <div class="space-y-2 text-sm">
                        <p><i class="fas fa-envelope text-gray-400 mr-2"></i>{{ $auditeur->mail }}</p>
                        <p><i class="fas fa-phone text-gray-400 mr-2"></i>{{ $auditeur->contact_tel ?? 'N/A' }}</p>
                        <p><i class="fas fa-folder text-gray-400 mr-2"></i>{{ $auditeur->genre_dossier }}</p>
                    </div>
                    <div class="flex gap-2 mt-4">
                        <button onclick="editAuditeur({{ $auditeur->id_auditeur }})"
                                class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg transition duration-300">
                            <i class="fas fa-edit mr-2"></i>Modifier
                        </button>
                        <form action="{{ route('auditeur.destroy', $auditeur->id_auditeur) }}" method="POST" class="flex-1"
                              onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet auditeur ?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg transition duration-300">
                                <i class="fas fa-trash mr-2"></i>Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    <i class="fas fa-inbox text-4xl mb-3 text-gray-300"></i>
                    <p class="text-lg">Aucun auditeur enregistré</p>
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if(isset($auditeurs) && $auditeurs->hasPages())
            <div class="mt-6">
                {{ $auditeurs->links() }}
            </div>
        @endif
    </div>
</div>

<script>
// Mapping des pays vers indicatifs et codes centre
const paysData = {
    "Côte d'Ivoire": { indicatif: '+225', centre: 'CI' },
    'France': { indicatif: '+33', centre: 'FR' },
    'Sénégal': { indicatif: '+221', centre: 'SN' },
    'Mali': { indicatif: '+223', centre: 'ML' },
    'Burkina Faso': { indicatif: '+226', centre: 'BF' },
    'Bénin': { indicatif: '+229', centre: 'BJ' },
    'Togo': { indicatif: '+228', centre: 'TG' },
    'Niger': { indicatif: '+227', centre: 'NE' },
    'Guinée': { indicatif: '+224', centre: 'GN' },
    'Cameroun': { indicatif: '+237', centre: 'CM' },
    'Gabon': { indicatif: '+241', centre: 'GA' },
    'Congo': { indicatif: '+242', centre: 'CG' },
    'RDC': { indicatif: '+243', centre: 'CD' },
    'Madagascar': { indicatif: '+261', centre: 'MG' },
    'Belgique': { indicatif: '+32', centre: 'BE' },
    'Suisse': { indicatif: '+41', centre: 'CH' },
    'Canada': { indicatif: '+1', centre: 'CA' },
    'États-Unis': { indicatif: '+1', centre: 'US' },
    'Maroc': { indicatif: '+212', centre: 'MA' },
    'Tunisie': { indicatif: '+216', centre: 'TN' },
    'Algérie': { indicatif: '+213', centre: 'DZ' }
};

// Auto-remplir l'indicatif et le centre basé sur le pays de résidence
document.getElementById('pays_residence').addEventListener('change', function() {
    const pays = this.value;
    if (paysData[pays]) {
        document.getElementById('indicatif_pays').value = paysData[pays].indicatif;
        document.getElementById('indicatif_whatsapp').value = paysData[pays].indicatif;
        document.getElementById('centre').value = paysData[pays].centre;
    }
});

// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const icon = document.getElementById(fieldId + '_icon');

    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

function editAuditeur(id) {
    // Redirection vers la page de modification (à implémenter)
    alert('Fonctionnalité de modification à implémenter pour l\'auditeur ID: ' + id);
}
</script>
@endsection
