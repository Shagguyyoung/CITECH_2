@extends('citech.layouts.app')

@section('title', $label ?? 'EME - Executive Masterium of Engineering')

@section('content')

<section class="min-h-screen bg-[#f24c21] px-2 sm:px-4 md:px-6 lg:px-8 xl:px-20">
    <!-- Header -->
    <header class="py-2 sm:py-3 md:py-4">
        <div class="w-full max-w-7xl mx-auto px-2 sm:px-4 md:px-6">
            <!-- Logo Grid -->
<div class="flex flex-row items-center justify-between gap-2 sm:gap-4">
    <!-- Logo CITech à gauche -->
    <div class="flex-shrink-0">
        <a href="{{ url('/') }}">
            <img src="{{ asset('assets/upload/img/logo_1.jpeg') }}" alt="Logo CITech" 
                 class="w-12 sm:w-16 md:w-20 lg:w-24 xl:w-28 h-auto">
        </a>
    </div>

    @if(isset($label))
        <!-- Texte centré -->
        <div class="flex-1 text-center px-1 sm:px-2 min-w-0">
            {{-- SIGLE --}}
            <span class="block text-white font-black tracking-widest
                 text-lg sm:text-xl md:text-2xl lg:text-3xl xl:text-5xl leading-none">
                {{ Str::upper($label) }}
            </span>

            {{-- TITRE LONG --}}
            <h1 class="mt-0.5 sm:mt-1 text-[10px] sm:text-xs md:text-sm lg:text-2xl
                       italic font-medium text-white">
                @if(Str::contains(strtoupper($label), 'EDE'))
                    Executive Doctorat of Engineering
                @elseif(Str::contains(strtoupper($label), 'EME'))
                    Executive Masterium of Engineering
                @elseif(Str::contains(strtoupper($label), 'EBE'))
                    Executive Bachelor of Engineering
                @endif
            </h1>
        </div>
    @endif

    <!-- Logo ABL à droite -->
    <div class="flex-shrink-0">
        <a href="{{ url('/') }}">
            <img src="{{ asset('assets/upload/img/logo_abl_ok.png') }}" alt="Logo ABL" 
                 class="w-12 sm:w-16 md:w-20 lg:w-24 xl:w-28 h-auto">
        </a>
    </div>
</div>

            <!-- Announcement -->
            <div class="mt-2 sm:mt-3 md:mt-4 py-1 sm:py-2 border-t border-b border-white/70">
    <marquee class="text-white italic font-bold text-sm sm:text-base md:text-lg"
             style="font-family: 'Times New Roman', Times, serif;">
        Prochaines rentrées → avril 2026 : EME Finance, EME Logistique, EME Data
    </marquee>
</div>


        </div>
    </header>

    <!-- Main Content -->
    <main class="bg-[#f24c21] min-h-[50px] sm:min-h-[80px] md:min-h-[100px] flex items-center py-4 sm:py-6 md:py-8">
    <div class="w-full max-w-7xl mx-auto px-2 sm:px-4 md:px-6">
		                <h1 class="text-lg sm:text-xl md:text-2xl font-bold mb-3 sm:mb-4 pl-2 sm:pl-3 md:pl-5 text-[#0c2b4e]">Espace Auditeurs</h1>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 sm:gap-8 md:gap-10 items-start md:flex">

            <form action="{{ route('auditeur.login.submit') }}" method="POST" class="space-y-3 sm:space-y-4 pl-2 sm:pl-3 md:pl-5">
    @csrf

   <div class="flex flex-col sm:flex-row items-start sm:items-center gap-3 sm:gap-4">

    <!-- INPUTS -->
    <div class="w-full sm:flex-1 space-y-2 sm:space-y-3">
        <div>
            <label class="block mb-1 text-white text-sm sm:text-base">Identifiant</label>
            <input
                type="text"
                name="matricule"
                required
                class="w-full px-3 sm:px-4 py-1.5 sm:py-2 rounded bg-white text-black focus:outline-none text-sm sm:text-base"
            >
        </div>

        <div>
            <label class="block mb-1 text-white text-sm sm:text-base">Mot de passe</label>
            <input
                type="password"
                name="mot_de_passe"
                required
                class="w-full px-3 sm:px-4 py-1.5 sm:py-2 rounded bg-white text-black focus:outline-none text-sm sm:text-base"
            >
        </div>

        <div class="text-white text-xs sm:text-sm font-bold pt-1 sm:pt-2">
            <p class="text-center">
                Mot de passe oublié? 
                <a href="{{ route('reset') }}" class="hover:text-gray-300 transition-colors duration-300">
                    Cliquez ici
                </a>
            </p>
        </div>
    </div> 

    <!-- BOUTON -->
    <div class="flex justify-center w-full sm:w-auto mt-2 sm:mt-0">
        <button type="submit" class="bt">
            <img
                src="{{ asset('assets/upload/img/button-1.png') }}"
                alt="Connexion"
                class="w-20 sm:w-28 md:w-20 lg:w-20 h-auto"
            >
        </button>
    </div>

</div>

</form>


            <!-- CENTRE : VIDEO -->
            <div class="flex justify-center px-2 sm:px-3 md:px-4 lg:pl-6">
                <iframe
                    class="w-full max-w-[280px] sm:max-w-sm md:max-w-md aspect-video"
                    src="https://www.youtube.com/embed/AfluK5jiWSQ?autoplay=1&loop=1&playlist=AfluK5jiWSQ"
                    frameborder="0"
                    allowfullscreen>
                </iframe>
            </div>

            <!-- DROITE : CONTACT -->
            <div class="text-white flex justify-center px-2 sm:px-3 md:px-4 lg:pl-8">
                <div class="flex flex-wrap justify-center gap-4 sm:gap-6 md:gap-8 items-center">

                    <!-- CONTACT -->
                    <div class="text-center">
                        <a href="mailto:admissions@blearn.net">
                            <p class="mb-2 sm:mb-3 text-sm sm:text-base">Nous contacter</p>
                            <i class="fa-solid fa-wifi text-4xl sm:text-5xl md:text-6xl"></i>
                        </a>
                    </div>

                    <!-- RESEAUX SOCIAUX (IMAGES LOCALES) -->
                    <div class="flex gap-3 sm:gap-4 pl-2 sm:pl-4 md:pl-6">
                        <a href="https://www.facebook.com/ismparisfrance" class="hover:opacity-80">
                            <img
                                src="{{ asset('assets/upload/img/facebook.png') }}"
                                alt="Facebook"
                                class="w-6 sm:w-8 md:w-10 h-auto"
                            >
                        </a>

                        <a href="https://www.linkedin.com/company/ism-paris-executive-education/?viewAsMember=true" class="hover:opacity-80">
                            <img
                                src="{{ asset('assets/upload/img/linkedin.png') }}"
                                alt="LinkedIn"
                                class="w-6 sm:w-8 md:w-10 h-auto"
                            >
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</main>



    <!-- Information Section -->
    <section class="bg-white border-2 sm:border-4 border-[#0c2b4e] rounded-lg sm:rounded-xl max-w-7xl mx-2 sm:mx-4 lg:mx-auto mt-6 sm:mt-8 md:mt-12">

        <!-- Content -->
        <div class="p-3 sm:p-4 md:p-6 lg:p-4 text-justify">
            <img
                src="{{ asset('assets/upload/img/image1.png') }}"
                alt="ISAE-ISM"
                class="float-none md:float-left mb-4 sm:mb-6 md:mr-6 lg:mr-8 md:mb-4 max-w-[150px] sm:max-w-[180px] md:max-w-[200px] h-auto rounded-lg mx-auto md:mx-0"
            >

            <div class="text-gray-700 text-xs sm:text-base md:text-lg leading-relaxed space-y-1 sm:space-y-4 md:space-y-5">
                <p class=" sm:pt-5 md:pt-6">
                    Fidèles à la vocation de l'ISAE-ISM Paris, nous proposons des formations qui allient l'excellence
                    d'une grande école d'ingénieurs française et la diffusion de l'esprit et du savoir-faire « ingénieur »
                    auprès du plus grand nombre. Ces EME (Bac+5) délocalisés en Blended Learning autorisent l'accès à la
                    formation sans quitter ni son pays ni son emploi.Ce format permet d’étudier à la fois de chez soi mais en contact permanent avec les enseignants 
                    et en face à face lors de regroupements réguliers.
                     Sur le plan pédagogique, l’accent est mis sur l’acquisition d’un savoir-faire opérationnel par la maitrise d’outils méthodologiques et pratiques.
					Vous aurez le choix entre 4 filières d'avenir avec 10 spécialités possibles :
                </p>
                <p class="">
                     la Data (Ingénierie Data, Intelligence Artificielle, Traitement Automatique du Langage),
                    <br>
                    la Finance (Finance d'entreprise ou Ingénierie financière),
                    <br>
                    la Logistique (Achats, Logistique industrielle, Management de la Supply Chain),
                    <br>
                    la Complexité(Généraliste, Environnementale).
                </p>

                <p class="italic text-[#0c2b4e] mt-4 sm:mt-5 md:mt-7">
                    L'esprit ingénieur est et restera sans aucun doute la solution dans un monde toujours plus complexe.
                </p>

                <p class="text-[#0c2b4e] text-sm sm:text-base"><strong>Professeur Alain RIVIERE</strong>, Recteur de CITech</p>
            </div>
        </div>

        <!-- Programs -->
     @if(isset($filieres) && count($filieres) > 0)
    <div class="p-4 sm:p-5 md:p-6 lg:p-8 pt-0 clear-both">
        <!-- En-tête haut -->


                 <div class="bg-[#f24c21] rounded-lg p-2 sm:p-3 text-center mb-3 sm:mb-4 max-w-xl sm:max-w-2xl mx-auto">
            <h2 class="text-white text-sm sm:text-base md:text-lg font-bold">Devenez la solution</h2>

            <h2 class="text-[#0c2b4e] text-sm sm:text-base md:text-lg font-bold">Choisissez votre diplome {{ $label ?? 'Choisissez votre diplôme' }}</h2>
        </div>

        <div class="space-y-2 mb-4 sm:mb-6 max-w-xl sm:max-w-2xl mx-auto">
            @foreach($filieres as $filiere)
                <a
                    href="{{ route('accueil', ['filiere' => $filiere->abreviation, 'niveau' => $niveau]) }}"
                    class="block bg-[#0c2b4e] hover:bg-[#163a5f] text-white text-center py-2 sm:py-3 px-3 sm:px-4 rounded-lg text-sm sm:text-base font-bold transition-colors"
                >
                    {{ $label }} {{ strtoupper($filiere->nom) }}
                </a>
            @endforeach
        </div>



        <div class="text-center mt-4 sm:mt-6 md:mt-8 max-w-xl sm:max-w-2xl mx-auto">
            <a
                href="{{ url()->previous() }}"
                class="inline-block px-4 sm:px-6 py-1.5 sm:py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 rounded-lg font-semibold transition-colors text-sm sm:text-base"
            >
                ← Retour
            </a>
        </div>
    </div>
@endif


    </section>


</section>

@endsection