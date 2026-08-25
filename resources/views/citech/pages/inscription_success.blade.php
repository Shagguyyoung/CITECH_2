<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inscription Réussie - CITech</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        @keyframes bounce-in {
            0% { transform: scale(0); opacity: 0; }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); opacity: 1; }
        }
        .bounce-in { animation: bounce-in 0.6s ease-out both; }

        @keyframes slide-up {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        .slide-up { animation: slide-up 0.5s ease-out both; }
    </style>
</head>

<body class="bg-white min-h-screen text-black">

<!-- Header -->
@if(isset($classe))
        @php
            // Déterminer le titre selon le niveau
            $niveauTitle = match($classe->niveau) {
                'Bachelor' => 'Executive Bachelor of Engineering',
                'Master' => 'Executive Masterium of Engineering',
                'Doctorat' => 'Executive Doctorat of Engineering',
                default => 'Formation Executive'
            };

            // Déterminer l'abréviation
            $abreviation = match($classe->niveau) {
                'Bachelor' => 'EBE',
                'Master' => 'EME',
                'Doctorat' => 'EDE',
                default => ''
            };

            // Obtenir le nom de la filière et la spécialisation
            $filiereNom = $classe->filiere->nom ?? '';
            $classeNom = $classe->nom ?? '';
        @endphp

        <div class="max-w-5xl mx-auto mb-8">
            <div class="rounded-2xl px-8 py-6 flex items-center justify-between shadow-2xl">
                <!-- Logo ISM Paris (gauche) -->
                <div class="flex items-center">
                    <img src="{{ asset('assets/upload/img/logo_1.jpeg') }}"
                         alt="ISM Paris"
                         class="h-24 md:h-32 object-contain p-1">
                </div>

                <!-- Titre central -->
                <div class="flex-1 text-center px-4">
                    <h1 class="text-gray-900 font-extrabold text-xl md:text-2xl lg:text-3xl italic uppercase tracking-tighter">
                        {{ $niveauTitle }}
                    </h1>
                    <h2 class="text-white font-black text-2xl md:text-3xl lg:text-4xl mt-2">
                        {{ $abreviation }} {{ $filiereNom }}
                    </h2>
                </div>

                <!-- Logo CiTech (droite) -->
                <div class="flex items-center">
                    <img src="{{ asset('assets/upload/img/logo-1-remove.png') }}"
                         alt="CiTech"
                         class="h-24 md:h-32 object-contain p-1">
                </div>
            </div>
        </div>
    @endif

<div class="flex items-center justify-center py-12 px-4">
    <div class="max-w-3xl w-full">

        <!-- Card -->
        <div class="bg-white rounded-3xl shadow-2xl border-4 border-[#f24c21] bounce-in">

            <!-- Header -->
            <div class="bg-[#f24c21] px-8 py-10 text-center">
                <div class="w-24 h-24 bg-white rounded-full mx-auto mb-4 flex items-center justify-center">
                    <svg class="w-14 h-14 text-[#f24c21]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h1 class="text-4xl font-bold text-white">Inscription Réussie</h1>
                <p class="text-white/90 mt-2">Bienvenue dans votre parcours de candidature</p>
            </div>

            <!-- Content -->
            <div class="p-10 slide-up">

                <p class="text-center text-lg mb-8">
                    🎉 Votre inscription a été enregistrée avec succès.  
                    Vos identifiants vous ont été transmis.
                </p>

                @if(session('matricule') || session('password'))
                <div class="border-2 border-black/10 rounded-2xl p-8 mb-8">

                    <h3 class="text-xl font-bold text-center mb-6">
                        Vos identifiants de connexion
                    </h3>

                    <div class="space-y-6">

                        @if(session('matricule'))
                        <div class="border rounded-xl p-6 flex justify-between items-center">
                            <div>
                                <p class="text-sm">Identifiant</p>
                                <p class="text-3xl font-bold">{{ session('matricule') }}</p>
                            </div>
                            <button onclick="copyToClipboard('matricule')" class="bg-[#f24c21] text-white px-4 py-2 rounded-lg">
                                Copier
                            </button>
                        </div>
                        @endif

                        @if(session('password'))
                        <div class="border rounded-xl p-6 flex justify-between items-center">
                            <div>
                                <p class="text-sm">Mot de passe</p>
                                <p class="text-3xl font-bold">{{ session('password') }}</p>
                            </div>
                            <button onclick="copyToClipboard('password')" class="bg-black text-white px-4 py-2 rounded-lg">
                                Copier
                            </button>
                        </div>
                        @endif

                    </div>
                </div>
                @endif

                <!-- Warning -->
                <div class="bg-[#f24c21]/10 border-l-4 border-[#f24c21] p-6 rounded-lg mb-8">
                    <p class="font-bold mb-1">Important</p>
                    <p class="text-sm">
                        Conservez précieusement vos identifiants et changez votre mot de passe lors de votre première connexion.
                    </p>
                </div>

                <!-- Action -->
                <div class="text-center">
                    <a href="{{ url('/') }}"
                       class="inline-block bg-black text-white px-10 py-4 rounded-xl font-bold hover:bg-[#f24c21] transition">
                        Retour à l'accueil
                    </a>
                </div>

            </div>
        </div>
    </div>
</div>

<footer class="bg-black text-white py-4 text-center">
    © {{ date('Y') }} CITech — Tous droits réservés
</footer>

<script>
function copyToClipboard(id) {
    navigator.clipboard.writeText(document.getElementById(id).innerText);
}
</script>

</body>
</html>
