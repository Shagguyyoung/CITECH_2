<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CITECH')</title>

    {{-- Favicon --}}
    <link rel="icon" href="{{ asset('assets/upload/dash_img/logo-1.png') }}" type="image/png">

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/font/fontawesome-free-7.1.0-web/css/all.css') }}">

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Rubik:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">

    {{-- CDN --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body {
            font-family: 'Rubik', 'Helvetica Neue', Helvetica, Arial, sans-serif;
        }
    </style>

    @stack('styles')
</head>

<body class="bg-gray-50 min-h-screen flex flex-col text-black">

<!-- ================= HEADER ================= -->
<header class="fixed top-0 inset-x-0 z-50 bg-white">

    <!-- ===== TOP BAR ===== -->
    <div class="bg-[#f24c21] shadow-md">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">

            <!-- Logo -->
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

<a href="{{ route('auditeur.dashboard') }}"
   class="flex items-center gap-3 text-white font-bold text-xl">
    <img src="{{ $ecoleLogo }}"
     class="w-16 h-16 p-1"
     alt="{{ $ecoleNom }}">
<span class="ml-2 text-lg font-semibold">{{ $ecoleNom }}</span>

</a>

            <!-- Profil -->
            <div class="relative">
                <button type="button"
                        onclick="toggleDropdown()"
                        class="flex items-center gap-3 bg-black/20 px-5 py-2 rounded-full
                               text-white hover:bg-black/30 transition font-medium">
                    <img src="{{ asset('assets/upload/img/person.png') }}"
                         class="w-7 h-7 rounded-full bg-white p-1">
                    <span class="hidden md:block">Mon compte</span>
                    <i class="fa-solid fa-chevron-down text-xs"></i>
                </button>

                <!-- Dropdown -->
                <div id="myDropdown"
                     class="hidden absolute right-0 mt-2 w-52 bg-white rounded-xl
                            shadow-lg overflow-hidden text-sm border border-gray-100">

                    <a href="{{ route('auditeur.profil') }}"
                       class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 text-black">
                        <i class="fa-solid fa-user text-[#f24c21]"></i>
                        Profil
                    </a>

                    <form method="POST" action="{{ route('auditeur.logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-3 px-5 py-3
                                       text-red-600 hover:bg-gray-50">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            Déconnexion
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <!-- ===== NAV BAR ===== -->
    <nav class="bg-white border-b border-gray-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-6">
            <ul class="flex flex-nowrap items-center gap-4 py-4
                       text-[15px] font-medium text-gray-700 overflow-x-auto">

                @php
                    $menu = [
                        ['Dashboard','dashboard.png','auditeur.dashboard'],
                        ['Engagement','liste.png','auditeur.engagement'],
                        ['Situation','carte.png','auditeur.situation'],
                        ['Versement','dollar.png','auditeur.versement'],
                        ['Info centre','batiments.png','auditeur.info.centre'],
                        ['Dossier','folder.png','auditeur.dossier'],
                        ['E-projet','copie.png','auditeur.e.projet'],
                        ['Test admission','edit.png','auditeur.test'],
                        ['Messagerie','forum.png','auditeur.messagerie'],
                        ['Memoire','forum.png','auditeur.memoire'],
                    ];
                @endphp

                @foreach($menu as [$label, $icon, $route])
                    <li class="shrink-0">
                        <a href="{{ route($route) }}"
                           class="flex items-center gap-3 px-5 py-2.5 rounded-lg
                                  transition-all duration-200 group
                                  {{ request()->routeIs($route)
                                      ? 'bg-black text-white shadow-md'
                                      : 'hover:bg-[#f24c21] hover:text-white' }}">

                            <img src="{{ asset("assets/upload/img/$icon") }}"
                                 class="w-6 h-6 object-contain {{ request()->routeIs($route) ? 'brightness-0 invert' : 'group-hover:brightness-0 group-hover:invert' }}">

                            <span class="whitespace-nowrap">{{ $label }}</span>
                        </a>
                    </li>
                @endforeach

            </ul>
        </div>
    </nav>

</header>

<!-- ================= CONTENU ================= -->
<main class="pt-32 flex-1">
    @yield('content')
</main>

<!-- ================= FOOTER ================= -->
<footer class="bg-black text-white text-center py-6 text-sm mt-auto border-t-4 border-[#f24c21]">
    <div class="max-w-7xl mx-auto px-4 flex flex-col md:flex-row justify-between items-center gap-4">
        <span>© {{ date('Y') }} CITECH. Tous droits réservés.</span>
        <div class="flex gap-4">
            <a href="#" class="hover:text-[#f24c21] transition">Mentions légales</a>
            <a href="#" class="hover:text-[#f24c21] transition">Contact</a>
        </div>
    </div>
</footer>

<!-- ================= SCRIPTS ================= -->
<script src="{{ asset('assets/js/app.js') }}"></script>
<script src="//unpkg.com/alpinejs" defer></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
function toggleDropdown() {
    document.getElementById('myDropdown').classList.toggle('hidden');
}

document.addEventListener('click', function (e) {
    if (!e.target.closest('.relative')) {
        document.getElementById('myDropdown')?.classList.add('hidden');
    }
});
</script>

@stack('scripts')

</body>
</html>
