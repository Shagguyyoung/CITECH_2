@extends('citech.layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="min-h-screen py-8 bg-gray-50">

<div class="w-full max-w-[1200px] mx-auto px-4">

    <!-- Logo + Slogan -->
    <div class="w-full bg-[#f24c21] py-4 rounded-lg mt-4">
    <div class="flex items-center justify-between px-4 md:px-8">

        <!-- Logo gauche -->
        <img src="{{ asset('assets/upload/img/logo_1.jpeg') }}"
             class="w-16 h-16 md:w-20 md:h-20 "
             alt="logo gauche">

        <!-- Texte centré -->
        <p class="text-white text-center text-base md:text-lg font-semibold italic">
            Atteindre l'Excellence par le savoir-faire
        </p>

        <!-- Logo droite -->
        <img src="{{ asset('assets/upload/img/logo-1-remove.png') }}"
             class="w-16 h-16 md:w-20 md:h-20 rounded-full"
             alt="logo droite">
    </div>
</div>


    <!-- Marquee -->
    <div class="w-full mt-3 text-center text-gray-700 text-sm md:text-base">
    <marquee>Prochaine Rentrées Octobre 2026 :  EME Finance, EME Logistique, EME Data , EME Complexité et EME Comportemental</marquee>
</div>


    <!-- Formulaire -->
<div class="w-full border-y-2 border-[#f24c21] py-3 mt-4">
    <div class="flex flex-col md:flex-row md:items-center md:justify-center gap-4">

        <!-- Texte Espace Auditeurs -->
        <div class="w-full md:w-auto">
            <p class="text-left md:text-center font-bold text-sm md:text-base text-black">
                Espace Auditeurs
            </p>
        </div>

        <!-- Formulaire -->
        <form action="{{ route('auditeur.login.submit') }}" method="POST" class="flex-1 flex flex-col md:flex-row items-center justify-center gap-4">
            @csrf

            <!-- Input Identifiant -->
            <div class="w-full md:w-64 space-y-1">
                <label class="block text-xs md:text-sm font-semibold text-[#f24c21]">Identifiant</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <input type="text" class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:border-[#0c2b4e] focus:ring-2 focus:ring-[#0c2b4e]/20 transition duration-300 text-sm"
                           name="matricule" value="{{ old('matricule') }}" placeholder="Votre identifiant" required>
                </div>
            </div>

            <!-- Input Mot de passe -->
            <div class="w-full md:w-64 space-y-1">
                <label class="block text-xs md:text-sm font-semibold text-[#f24c21]">Mot de passe</label>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <input type="password" class="w-full pl-10 pr-4 py-2 border border-gray-200 rounded-lg focus:border-[#0c2b4e] focus:ring-2 focus:ring-[#0c2b4e]/20 transition duration-300 text-sm"
                           name="mot_de_passe" placeholder="••••••••" required>
                </div>
            </div>

            <!-- Bouton de connexion -->
            <button type="submit"
                class="w-12 h-12 md:w-14 md:h-14 bg-[#f24c21] hover:bg-gray-800 transition rounded-full flex items-center justify-center shadow-md flex-shrink-0">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 md:w-8 md:h-8 text-white" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8.111 16.803a4.5 4.5 0 017.778 0M5.053 13.318a9 9 0 0113.894 0M2.5 9.5a13 13 0 0119 0M12 20h.01"/>
                </svg>
            </button>
        </form>
    </div>

    <!-- Lien Mot de passe oublié -->
    <div class="w-full text-center mt-3">
        <!-- Remplacer route('reset') par # si la route n'existe pas encore -->
        <a href="{{ route('reset') }}" class="text-sm md:text-base underline hover:text-gray-300 transition-colors duration-300">
            Mot de passe oublié ?
        </a>
    </div>

    <!-- Message d'erreur -->
    <div class="w-full text-red-600 text-sm md:text-base mt-2 text-center">
        @error('error')
            {{ $message }}
        @enderror
    </div>
</div>

    <!-- Logos de connexion -->
 <div class="w-full flex justify-center gap-4 md:gap-6 mt-4 flex-wrap">
    <a href="{{ route('filiere.niveau', 'BACHELOR') }}"
       class="w-24 h-24 md:w-28 md:h-28 rounded-full overflow-hidden shadow-md hover:scale-105 transition-transform">
        <img src="{{ asset('assets/upload/img/ebe-1.jpeg') }}" class="w-full h-full object-cover">
    </a>

    <a href="{{ route('filiere.niveau', 'MASTER') }}"
       class="w-24 h-24 md:w-28 md:h-28 rounded-full overflow-hidden shadow-md hover:scale-105 transition-transform">
        <img src="{{ asset('assets/upload/img/eme-1.png') }}" class="w-full h-full object-cover">
    </a>

    <a href="{{ route('filiere.niveau', 'DOCTORAT') }}"
       class="w-24 h-24 md:w-28 md:h-28 rounded-full overflow-hidden shadow-md hover:scale-105 transition-transform">
        <img src="{{ asset('assets/upload/img/ede-1.jpeg') }}" class="w-full h-full object-cover">
    </a>
</div>




    <!-- Cadre texte -->
    <div class="w-full max-w-[1000px] mx-auto border-2 border-[#f24c21] rounded-xl p-6 md:p-8 mt-6 bg-white shadow-md">

    <!-- Texte descriptif -->
    <div id="textBox"
     class="text-gray-700 text-sm md:text-base leading-relaxed text-justify overflow-hidden transition-all duration-500"
     style="max-height: 150px;">

    <p class="mb-4">
        Le <strong>CAF Institute of Technology (CITech)</strong> a été créé pour être l’Université de Technologie propre à la Compagnie Académique de Formation (CAF), son pôle d’excellence. Il a l’ambition d’être pour le continent africain l’équivalent du MIT américain.
    </p>

    <p class="mb-4">
        Bâties sur un modèle pédagogique spécifique qui a prouvé depuis plus d’une décennie son efficacité et sa performance auprès des très grandes institutions universitaires françaises comme africaines, les formations et diplômes proposés par CITech ont pour objectifs principaux :
    </p>

    <ul class="list-disc list-inside space-y-1 mb-4 pl-4">
        <li>Faire atteindre à tous les apprenants, et non seulement à une partie d’entre eux, l’excellence dans les compétences visées.</li>
        <li>Permettre à toutes et à tous, y compris ceux qui travaillent, d’accéder à ce qui se fait de mieux dans la spécialité choisie et cela à toute période de leur vie.</li>
        <li>Sortir de nos formations avec des savoir-faire opérationnels et de niveau international.</li>
        <li>Avoir la capacité de matérialiser le savoir-faire acquis à travers la création de produits, de services et d’entreprises.</li>
    </ul>

    <p class="mb-4">
        Pour réussir ce défi, nous sommes accompagnés par des équipes d’enseignants d’exception, passionnés et reconnus internationalement parmi les meilleurs dans leurs spécialités.
    </p>
  <p class="mb-4">Si vous recherchez l’Excellence, tout en maintenant votre activité sans avoir à quitter votre lieu de résidence, vous êtes au bon endroit ! <br>
Professeur Alain RIVIERE, Recteur de CITech</p>
</div>


    <!-- Bouton suite -->
    <div class="w-full text-center mt-4">
        <span
            id="toggleBtn"
            class="text-sm md:text-base font-semibold text-[#f24c21] cursor-pointer hover:underline transition"
        >
            (suite)
        </span>
    </div>

</div>


    <!-- Social -->
    <p class="text-center text-[#f24c21] font-semibold text-base mt-4">Nous contacter</p>

    <div class="flex justify-center gap-4 md:gap-6 mt-2">
        @foreach (['facebook','whatsapp','linkedin'] as $s)
        <div class="w-8 h-8 md:w-10 md:h-10">
            <img src="{{ asset('assets/upload/img/' . $s . '.png') }}" class="w-full">
        </div>
        @endforeach
    </div>

</div>

</div>

<!-- ******JAVASCRIPT****** -->
<script>
const textBox = document.getElementById("textBox");
const toggleBtn = document.getElementById("toggleBtn");

toggleBtn.addEventListener("click", () => {
    if (textBox.classList.contains("open")) {
        textBox.style.maxHeight = "60px";
        toggleBtn.textContent = "(suite)";
    } else {
        textBox.style.maxHeight = textBox.scrollHeight + "px";
        toggleBtn.textContent = "(lire moins)";
    }
    textBox.classList.toggle("open");
});
</script>

@endsection
