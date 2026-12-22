<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $evenement->nom_eve }} – Inscription</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('assets/upload/dash_img/logo-1.png') }}" type="image/png">

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        .flash-message {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            animation: slideIn 0.5s ease;
        }

        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>

{{-- Flash Message --}}
@if(session('success'))
    <div class="flash-message bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg">
        {{ session('success') }}
    </div>
@endif

<!-- Wrapper unique avec l'image de fond -->
<div class="bg-[url('{{ asset('assets/upload/img/free-event-listing-sites.jpg') }}')] bg-no-repeat bg-cover min-h-96 shadow-var relative">
    <!-- Overlay blanc flou sur tout le haut -->
    <div class="absolute inset-0 bg-white/40 backdrop-blur-sm pointer-events-none z-0"></div>

    <header class="relative z-10">
        <nav class="py-4 px-4 sm:px-8 md:px-16 lg:px-32">
            <a href="#">
                <div>
<img
    class="w-20 h-20 sm:w-28 sm:h-28 md:w-32 md:h-32"
    src="{{ asset('assets/upload/img/logo-new.png') }}"
    alt="Logo"
>                </div>
            </a>
        </nav>
    </header>

    <!-- SECTION principale -->
    <section class="">
        <div class="absolute inset-0"></div>
        <div class="relative z-10 flex flex-col lg:flex-row justify-between items-center max-w-7xl mx-auto px-4 sm:px-6 md:px-8 pb-10 pt-3 gap-6 lg:gap-8 min-h-[75vh]">

            <!-- Titre avec infos événement -->
            <div class="text-center">
                <div class="inline-flex bg-black/10 backdrop-blur-sm text-black px-4 py-2 rounded-full mb-4 text-sm">
                    <span class="mx-2">📅 {{ $evenement->date->format('d/m/Y') }}</span>
                    @if($evenement->lieu)
                    <span class="mx-2">📍 {{ $evenement->lieu }}</span>
                    @endif
                </div>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl text-black uppercase font-semibold text-center lg:text-center max-w-xs sm:max-w-4xl lg:max-w-4xl self-center">
                    {{ strtoupper($evenement->nom_eve) }}
                </h1>
            </div>


            

            <!-- Formulaire flottant -->
            <div class="bg-white rounded-2xl shadow-2xl p-4 sm:p-6 w-full max-w-sm lg:-mb-48 z-20 relative flex-shrink-0 self-end">

                <form method="POST" action="{{ route('inscription.store', $evenement->id) }}" class="flex flex-col gap-3 py-3">
                    @csrf

                    <input type="text" name="nom" placeholder="Nom en majuscule"
                           value="{{ old('nom') }}"
                           class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('nom') border-red-500 @enderror" required>
                    @error('nom') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    <input type="text" name="prenom" placeholder="Prénom en majuscule"
                           value="{{ old('prenom') }}"
                           class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('prenom') border-red-500 @enderror" required>
                    @error('prenom') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    <select name="pays" id="pays"
                            class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 focus:outline-none focus:border-blue-500 transition-colors @error('pays') border-red-500 @enderror" required>
                        <option value="">🌍 Sélectionner un pays</option>
                        <option value="Côte d'Ivoire" {{ old('pays') == 'Côte d\'Ivoire' ? 'selected' : '' }}>🇨🇮 Côte d'Ivoire</option>
                        <option value="France" {{ old('pays') == 'France' ? 'selected' : '' }}>🇫🇷 France</option>
                        <option value="Canada" {{ old('pays') == 'Canada' ? 'selected' : '' }}>🇨🇦 Canada</option>
                        <option value="Sénégal" {{ old('pays') == 'Sénégal' ? 'selected' : '' }}>🇸🇳 Sénégal</option>
                        <option value="Belgique" {{ old('pays') == 'Belgique' ? 'selected' : '' }}>🇧🇪 Belgique</option>
                        <option value="Suisse" {{ old('pays') == 'Suisse' ? 'selected' : '' }}>🇨🇭 Suisse</option>
                        <option value="Luxembourg" {{ old('pays') == 'Luxembourg' ? 'selected' : '' }}>🇱🇺 Luxembourg</option>
                        <option value="Maroc" {{ old('pays') == 'Maroc' ? 'selected' : '' }}>🇲🇦 Maroc</option>
                        <option value="Tunisie" {{ old('pays') == 'Tunisie' ? 'selected' : '' }}>🇹🇳 Tunisie</option>
                        <option value="Algérie" {{ old('pays') == 'Algérie' ? 'selected' : '' }}>🇩🇿 Algérie</option>
                    </select>
                    @error('pays') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    <input type="email" name="email" placeholder="Votre adresse email"
                           value="{{ old('email') }}"
                           class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('email') border-red-500 @enderror" required>
                    @error('email') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    <div class="grid grid-cols-2 gap-3">
                        <input id="indicatif" type="text" name="indicatif_pays" placeholder="+225"
                               value="{{ old('indicatif_pays') }}"
                               class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('indicatif_pays') border-red-500 @enderror" readonly>
                        <input type="tel" name="telephone" placeholder="Mobile : 00-00-00-00"
                               value="{{ old('telephone') }}"
                               class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('telephone') border-red-500 @enderror" required>
                    </div>
                    @error('indicatif_pays') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror
                    @error('telephone') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    <input type="tel" name="telephone_confirmation" placeholder="Confirmer le mobile : 00-00-00-00"
                           value="{{ old('telephone_confirmation') }}"
                           class="border border-gray-300 rounded-lg px-4 py-2.5 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:border-blue-500 transition-colors @error('telephone_confirmation') border-red-500 @enderror" required>
                    @error('telephone_confirmation') <small class="text-red-500 text-xs">{{ $message }}</small> @enderror

                    {{-- reCAPTCHA --}}
                    <div class="flex items-center gap-3 py-2">
                        <input type="checkbox" class="w-5 h-5" required>
                        <span class="text-sm text-gray-700">Je ne suis pas un robot</span>
                        <img src="https://www.gstatic.com/recaptcha/api2/logo_48.png" class="w-8 ml-auto" alt="reCAPTCHA">
                    </div>

                    <button type="submit"
                            class="w-full bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white font-bold py-3 px-4 rounded-lg text-xs uppercase tracking-wider transition-colors duration-300 cursor-pointer mt-1 leading-snug">
                        ✅ VALIDER MON INSCRIPTION DE LA REUNION DE PRESENTATION
                    </button>
                </form>
            </div>
        </div>
    </section>

</div>

<!-- FOOTER -->
<footer class="w-full bg-white text-black pt-16 sm:pt-24 md:pt-32 lg:pt-40 pb-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-8">

        <!-- Copyright -->
        <div class="border-t border-black mt-10 pt-6 text-center text-gray-500 text-xs">
            <p class="text-black text-sm">L'équipe d'ISAE-ISM Paris Executive Education 📞 +225 07 14209291</p>
            Copyright 2026 © Blearn
        </div>
    </div>
</footer>

<script>
// Auto-dismiss flash message
setTimeout(() => {
    document.querySelector('.flash-message')?.remove();
}, 4000);

// Données des pays avec indicatifs téléphoniques
const paysData = {
    'Côte d\'Ivoire': { indicatif: '+225' },
    'France': { indicatif: '+33' },
    'Canada': { indicatif: '+1' },
    'Sénégal': { indicatif: '+221' },
    'Belgique': { indicatif: '+32' },
    'Suisse': { indicatif: '+41' },
    'Luxembourg': { indicatif: '+352' },
    'Maroc': { indicatif: '+212' },
    'Tunisie': { indicatif: '+216' },
    'Algérie': { indicatif: '+213' },
    'Mali': { indicatif: '+223' },
    'Burkina Faso': { indicatif: '+226' },
    'Niger': { indicatif: '+227' },
    'Togo': { indicatif: '+228' },
    'Bénin': { indicatif: '+229' },
    'Mauritanie': { indicatif: '+222' },
    'Guinée': { indicatif: '+224' },
    'Cameroun': { indicatif: '+237' },
    'Gabon': { indicatif: '+241' },
    'RDC': { indicatif: '+243' },
    'Rwanda': { indicatif: '+250' },
    'Burundi': { indicatif: '+257' },
    'Djibouti': { indicatif: '+253' },
    'Tchad': { indicatif: '+235' },
    'Centrafrique': { indicatif: '+236' },
    'Égypte': { indicatif: '+20' },
    'Tunisie': { indicatif: '+216' },
    'Algérie': { indicatif: '+213' },
    'Libye': { indicatif: '+218' },
    'Maurice': { indicatif: '+230' },
    'Comores': { indicatif: '+269' },
    'Madagascar': { indicatif: '+261' },
    'Angola': { indicatif: '+244' },
    'Cap-Vert': { indicatif: '+238' },
    'Seychelles': { indicatif: '+248' },
    'São Tomé-et-Principe': { indicatif: '+239' },
    'Guinée équatoriale': { indicatif: '+240' },
    'Ghana': { indicatif: '+233' },
    'Nigéria': { indicatif: '+234' },
    'Sierra Leone': { indicatif: '+232' },
    'Libéria': { indicatif: '+231' },
    'Gambie': { indicatif: '+220' },
    'Guinée-Bissau': { indicatif: '+245' },
    'Afrique du Sud': { indicatif: '+27' },
    'Namibie': { indicatif: '+264' },
    'Botswana': { indicatif: '+267' },
    'Zimbabwe': { indicatif: '+263' },
    'Zambie': { indicatif: '+260' },
    'Malawi': { indicatif: '+265' },
    'Mozambique': { indicatif: '+258' },
    'Eswatini': { indicatif: '+268' },
    'Lesotho': { indicatif: '+266' },
    'Éthiopie': { indicatif: '+251' },
    'Érythrée': { indicatif: '+291' },
    'Soudan': { indicatif: '+249' },
    'Soudan du Sud': { indicatif: '+211' },
    'Ouganda': { indicatif: '+256' },
    'Kenya': { indicatif: '+254' },
    'Tanzanie': { indicatif: '+255' },
    'Rwanda': { indicatif: '+250' },
    'Burundi': { indicatif: '+257' },
    'Allemagne': { indicatif: '+49' },
    'Autriche': { indicatif: '+43' },
    'Pays-Bas': { indicatif: '+31' },
    'Espagne': { indicatif: '+34' },
    'Portugal': { indicatif: '+351' },
    'Italie': { indicatif: '+39' },
    'Royaume-Uni': { indicatif: '+44' },
    'Irlande': { indicatif: '+353' },
    'Danemark': { indicatif: '+45' },
    'Suède': { indicatif: '+46' },
    'Norvège': { indicatif: '+47' },
    'Finlande': { indicatif: '+358' },
    'Pologne': { indicatif: '+48' },
    'République tchèque': { indicatif: '+420' },
    'Slovaquie': { indicatif: '+421' },
    'Hongrie': { indicatif: '+36' },
    'Roumanie': { indicatif: '+40' },
    'Bulgarie': { indicatif: '+359' },
    'Grèce': { indicatif: '+30' },
    'Turquie': { indicatif: '+90' },
    'États-Unis': { indicatif: '+1' },
    'Mexique': { indicatif: '+52' },
    'Brésil': { indicatif: '+55' },
    'Argentine': { indicatif: '+54' },
    'Chili': { indicatif: '+56' },
    'Colombie': { indicatif: '+57' },
    'Pérou': { indicatif: '+51' },
    'Venezuela': { indicatif: '+58' },
    'Équateur': { indicatif: '+593' },
    'Bolivie': { indicatif: '+591' },
    'Paraguay': { indicatif: '+595' },
    'Uruguay': { indicatif: '+598' },
    'Guyana': { indicatif: '+592' },
    'Suriname': { indicatif: '+597' },
    'Guyane française': { indicatif: '+594' },
    'Haïti': { indicatif: '+509' },
    'Cuba': { indicatif: '+53' },
    'République dominicaine': { indicatif: '+1-809' },
    'Porto Rico': { indicatif: '+1-787' },
    'Jamaïque': { indicatif: '+1-876' },
    'Trinité-et-Tobago': { indicatif: '+1-868' },
    'Bahamas': { indicatif: '+1-242' },
    'Barbade': { indicatif: '+1-246' },
    'Saint-Christophe-et-Niévès': { indicatif: '+1-869' },
    'Antigua-et-Barbuda': { indicatif: '+1-268' },
    'Dominique': { indicatif: '+1-767' },
    'Sainte-Lucie': { indicatif: '+1-758' },
    'Saint-Vincent-et-les-Grenadines': { indicatif: '+1-784' },
    'Grenade': { indicatif: '+1-473' },
    'Belize': { indicatif: '+501' },
    'Costa Rica': { indicatif: '+506' },
    'Salvador': { indicatif: '+503' },
    'Guatemala': { indicatif: '+502' },
    'Honduras': { indicatif: '+504' },
    'Nicaragua': { indicatif: '+505' },
    'Panama': { indicatif: '+507' },
    'Chine': { indicatif: '+86' },
    'Japon': { indicatif: '+81' },
    'Corée du Sud': { indicatif: '+82' },
    'Inde': { indicatif: '+91' },
    'Indonésie': { indicatif: '+62' },
    'Malaisie': { indicatif: '+60' },
    'Singapour': { indicatif: '+65' },
    'Thaïlande': { indicatif: '+66' },
    'Vietnam': { indicatif: '+84' },
    'Philippines': { indicatif: '+63' },
    'Birmanie': { indicatif: '+95' },
    'Cambodge': { indicatif: '+855' },
    'Laos': { indicatif: '+856' },
    'Bangladesh': { indicatif: '+880' },
    'Pakistan': { indicatif: '+92' },
    'Sri Lanka': { indicatif: '+94' },
    'Népal': { indicatif: '+977' },
    'Bhoutan': { indicatif: '+975' },
    'Maldives': { indicatif: '+960' },
    'Afghanistan': { indicatif: '+93' },
    'Iran': { indicatif: '+98' },
    'Irak': { indicatif: '+964' },
    'Arabie saoudite': { indicatif: '+966' },
    'Émirats arabes unis': { indicatif: '+971' },
    'Qatar': { indicatif: '+974' },
    'Koweït': { indicatif: '+965' },
    'Bahreïn': { indicatif: '+973' },
    'Oman': { indicatif: '+968' },
    'Yémen': { indicatif: '+967' },
    'Jordanie': { indicatif: '+962' },
    'Liban': { indicatif: '+961' },
    'Syrie': { indicatif: '+963' },
    'Israël': { indicatif: '+972' },
    'Palestine': { indicatif: '+970' },
    'Chypre': { indicatif: '+357' },
    'Russie': { indicatif: '+7' },
    'Ukraine': { indicatif: '+380' },
    'Biélorussie': { indicatif: '+375' },
    'Moldavie': { indicatif: '+373' },
    'Géorgie': { indicatif: '+995' },
    'Arménie': { indicatif: '+374' },
    'Azerbaïdjan': { indicatif: '+994' },
    'Kazakhstan': { indicatif: '+7' },
    'Ouzbékistan': { indicatif: '+998' },
    'Turkménistan': { indicatif: '+993' },
    'Kirghizistan': { indicatif: '+996' },
    'Tadjikistan': { indicatif: '+992' },
    'Mongolie': { indicatif: '+976' },
    'Australie': { indicatif: '+61' },
    'Nouvelle-Zélande': { indicatif: '+64' },
    'Fidji': { indicatif: '+679' },
    'Papouasie-Nouvelle-Guinée': { indicatif: '+675' },
};

document.addEventListener('DOMContentLoaded', function() {
    const paysSelect = document.getElementById('pays');
    const indicatifInput = document.getElementById('indicatif');

    if (paysSelect) {
        const ancienPays = paysSelect.value;
        if (ancienPays && paysData[ancienPays]) {
            indicatifInput.value = paysData[ancienPays].indicatif;
        }

        paysSelect.addEventListener('change', function() {
            const paysSelectionne = this.value;
            if (paysData[paysSelectionne]) {
                indicatifInput.value = paysData[paysSelectionne].indicatif;
            } else {
                indicatifInput.value = '';
            }
        });
    }
});
</script>

</body>
</html>
