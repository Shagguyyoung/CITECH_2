@extends('citech.layouts.app')

@section('title', 'Accueil')

@section('content')
<div class="w-full max-w-[1200px] mx-auto px-4">

    <!-- Logo + Slogan -->
    <div class="w-full bg-[#f24c21] text-center py-6 rounded-lg mt-4 shadow-lg">
        <img src="{{ asset('assets/upload/img/logo-1-remove.png') }}"
             class="w-40 h-40 md:w-44 md:h-44 rounded-full mx-auto bg-white p-2 object-contain" alt="logo">

        <p class="text-white text-lg md:text-2xl font-semibold italic mt-4 tracking-wide">
            Atteindre l'Excellence par le savoir-faire
        </p>
    </div>

    <!-- Marquee -->
    <div class="w-full mt-3 text-center text-black font-medium text-sm md:text-base bg-gray-50 py-2 rounded">
        <marquee>{!! $texte_defilant !!}</marquee>
    </div>

    <!-- Formulaire -->
    <div class="w-full border-y-2 border-[#f24c21] py-8 mt-4 bg-white">
        <p class="text-center font-bold text-xl md:text-2xl mb-8 text-black">Espace Auditeurs</p>

        <form class="flex flex-col md:flex-row items-end justify-center gap-6">
            <div class="w-full md:w-1/3">
                <label class="block text-sm font-bold text-[#f24c21] mb-2 uppercase tracking-wide">Identifiant</label>
                <input type="text" class="w-full border-2 border-gray-200 focus:border-[#f24c21] rounded-lg p-3 outline-none transition-colors" required>
            </div>

            <div class="w-full md:w-1/3">
                <label class="block text-sm font-bold text-[#f24c21] mb-2 uppercase tracking-wide">Mot de passe</label>
                <input type="password" class="w-full border-2 border-gray-200 focus:border-[#f24c21] rounded-lg p-3 outline-none transition-colors" required>
            </div>

            <button type="submit"
                class="w-full md:w-auto px-8 h-[52px] bg-[#f24c21] hover:bg-black transition-colors duration-300 rounded-lg flex items-center justify-center shadow-lg group">

                <!-- Icône WiFi SVG -->
                <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-white group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24"
                     stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          d="M8.111 16.803a4.5 4.5 0 017.778 0M5.053 13.318a9 9 0 0113.894 0M2.5 9.5a13 13 0 0119 0M12 20h.01"/>
                </svg>
            </button>
        </form>
    </div>

    <!-- Logos de connexion -->
    <div class="w-full flex justify-center gap-6 md:gap-12 mt-10 flex-wrap">
        <a href="{{ route('filiere.niveau', 'BACHELOR') }}"
           class="group w-36 h-36 md:w-44 md:h-44 rounded-full overflow-hidden shadow-lg border-4 border-transparent hover:border-[#f24c21] transition-all duration-300">
            <img src="{{ asset('assets/upload/img/ebe-1.jpeg') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </a>

        <a href="{{ route('filiere.niveau', 'MASTER') }}"
           class="group w-36 h-36 md:w-44 md:h-44 rounded-full overflow-hidden shadow-lg border-4 border-transparent hover:border-[#f24c21] transition-all duration-300">
            <img src="{{ asset('assets/upload/img/eme-1.jpeg') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </a>

        <a href="{{ route('filiere.niveau', 'DOCTORAT') }}"
           class="group w-36 h-36 md:w-44 md:h-44 rounded-full overflow-hidden shadow-lg border-4 border-transparent hover:border-[#f24c21] transition-all duration-300">
            <img src="{{ asset('assets/upload/img/ede-1.jpeg') }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
        </a>
    </div>

    <!-- Cadre texte -->
    <div id="textBox"
         class="w-full max-w-[1000px] mx-auto border-l-4 border-[#f24c21] bg-gray-50 rounded-r-lg p-6 mt-10 text-black text-sm md:text-base leading-7 overflow-hidden max-h-[80px] transition-all duration-500 relative">
        {!! $texte_descriptif !!}
        <div class="absolute bottom-0 left-0 w-full h-10 bg-gradient-to-t from-gray-50 to-transparent"></div>
    </div>

    <div class="w-full text-center mt-3">
        <button id="toggleBtn" class="px-6 py-2 text-sm md:text-base font-bold text-[#f24c21] hover:text-white hover:bg-[#f24c21] border border-[#f24c21] rounded-full transition-all duration-300">
            Lire la suite
        </button>
    </div>

    <!-- Social -->
    <div class="mt-12 mb-8 border-t border-gray-200 pt-8">
        <p class="text-center text-black font-bold text-lg mb-6">Nous contacter</p>

        <div class="flex justify-center gap-6 md:gap-8">
            @foreach (['facebook','whatsapp','linkedin'] as $s)
            <a href="#" class="w-12 h-12 md:w-14 md:h-14 rounded-full bg-white shadow-md flex items-center justify-center hover:scale-110 transition-transform duration-300 border border-gray-100 hover:border-[#f24c21]">
                <img src="{{ asset('assets/upload/img/' . $s . '.png') }}" class="w-8 h-8 object-contain">
            </a>
            @endforeach
        </div>
    </div>

</div>

<!-- ******JAVASCRIPT****** -->
<script>
const textBox = document.getElementById("textBox");
const button = document.getElementById("toggleBtn");

button.addEventListener("click", () => {
    if (textBox.classList.contains("open")) {
        textBox.style.maxHeight = "80px";
        button.textContent = "Lire la suite";
    } else {
        textBox.style.maxHeight = textBox.scrollHeight + "px";
        button.textContent = "Lire moins";
    }
    textBox.classList.toggle("open");
});
</script>

@endsection
