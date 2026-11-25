<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ $evenement->nom_eve }} – Inscription</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    keyframes: {
                        slideIn: {
                            '0%':   { transform: 'translateX(100%)', opacity: '0' },
                            '100%': { transform: 'translateX(0)',    opacity: '1' },
                        },
                        fadeIn: {
                            '0%':   { opacity: '0' },
                            '100%': { opacity: '1' },
                        },
                        popIn: {
                            '0%':   { transform: 'scale(0.8)', opacity: '0' },
                            '100%': { transform: 'scale(1)',   opacity: '1' },
                        },
                    },
                    animation: {
                        'slide-in': 'slideIn 0.5s ease',
                        'fade-in':  'fadeIn 0.3s ease',
                        'pop-in':   'popIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275)',
                    },
                },
            },
        };
    </script>
</head>
<body class="bg-white">

{{-- Flash Message --}}
@if(session('success'))
    <div class="flash-message fixed top-5 right-5 z-[9999] bg-white text-[#1e1e1e] px-[1.2rem] py-[0.6rem] rounded-lg border-l-[6px] border-[#f24c21] shadow-[4px_4px_0_rgba(0,0,0,0.08)] font-medium text-[0.85rem] animate-slide-in">
        {{ session('success') }}
    </div>
@endif

<!-- ===== POPUP DE CONFIRMATION SIMPLE ===== -->
<div id="confirmationPopup"
     class="{{ session()->has('success') ? 'flex' : 'hidden' }} fixed inset-0 w-full h-full bg-black/60 justify-center items-center z-[10000] animate-fade-in">
    <div class="bg-white rounded-2xl px-[1.8rem] py-8 max-w-[400px] w-[90%] text-center shadow-[0_20px_60px_rgba(0,0,0,0.3)] border-4 border-[#f24c21] animate-pop-in">
        <div class="text-[3.5rem] mb-[0.3rem]">✅</div>
        <h2 class="text-[1.3rem] font-bold text-[#1e1e1e] mb-2">
            Merci pour votre <span class="text-[#f24c21]">inscription</span> !
        </h2>
        <p class="text-[0.9rem] text-[#4a4a4a] leading-normal mb-[1.2rem]">
            Vous recevrez par <strong class="text-[#f24c21]">email</strong> toutes les informations concernant la réunion.
        </p>
        <button type="button" onclick="closePopup()"
                class="bg-[#f24c21] text-white font-bold px-8 py-[0.6rem] rounded-xl border-2 border-[#d63e1a] shadow-[3px_3px_0_#a83214] text-[0.85rem] cursor-pointer uppercase tracking-wider transition-all duration-150 hover:bg-[#d63e1a] hover:translate-x-[2px] hover:translate-y-[2px] hover:shadow-[1px_1px_0_#a83214]">
            OK
        </button>
    </div>
</div>

{{-- ===== SCRIPT DU POPUP ===== --}}
<script>
function closePopup() {
    var popup = document.getElementById('confirmationPopup');
    if (popup) {
        popup.classList.remove('flex');
        popup.classList.add('hidden');
    }
}
</script>

<div class="bg-white min-h-screen p-4">

    <div class="max-w-[460px] mx-auto bg-white rounded-[1.2rem] p-[1.2rem] border border-slate-200 shadow-[0_4px_20px_rgba(0,0,0,0.08)]">

        {{-- LOGOS --}}
        <div class="flex items-center justify-center gap-4 pb-4 border-b border-black/[0.08] mb-4">
            <img src="{{ asset('assets/upload/img/logo_1.jpeg') }}" class="h-[55px]" alt="Logo 1">
            <div class="w-px h-10 bg-slate-300"></div>
            <img src="{{ asset('assets/upload/img/logo-1.jpeg') }}" class="h-[55px]" alt="Logo 2">
        </div>

        {{-- TITRE --}}
        <h1 class="text-center font-black text-[1.30rem] leading-[1.15] text-slate-900  my-[0.4rem]">
            {{ $evenement->nom_eve }}
        </h1>

        {{-- SOUS-TITRE --}}
        <p class="text-center text-[0.7rem] font- text-slate-800 tracking-wider mb-[0.8rem]">
            {!! nl2br(e($evenement->sous_titre)) !!}
        </p>

        {{-- BADGES DATE / HEURE / LIEU --}}
        <div class="flex flex-col items-center gap-[0.4rem] mb-4">
            <div class="inline-flex items-center gap-[0.6rem] bg-white rounded-full px-4 py-[0.4rem] shadow-[0_2px_8px_rgba(0,0,0,0.08)] text-xs font-bold text-slate-900 border-2 border-red-500">
                <span>📅 {{ $evenement->date->format('d/m/Y') }}</span>
                <span class="w-px h-[14px] bg-slate-300"></span>
                <span>🕒 Heure : {{ \Carbon\Carbon::parse($evenement->heure)->format('H\hi') }} GMT</span>
            </div>

            @if($evenement->lieu)
                <div class="inline-flex items-center gap-[0.6rem] bg-white rounded-full px-4 py-[0.4rem] shadow-[0_2px_8px_rgba(0,0,0,0.08)] text-xs font-bold text-slate-900 border-2 border-red-500">
                    <span>📍 {{ $evenement->lieu }}</span>
                </div>
            @endif
        </div>

        {{-- FORMULAIRE ORANGE --}}
        <form method="POST" action="{{ route('inscription.store', $evenement->id) }}">
            @csrf

            <div class="bg-[#f24c21] rounded-2xl p-[0.9rem]">

                {{-- Nom --}}
                <div class="flex items-center bg-white rounded-[0.6rem] px-[0.8rem] py-[0.55rem] mb-2 gap-2 @error('nom') border-2 border-red-500 @enderror">
                    <label class="text-[0.78rem] font-bold text-slate-800 min-w-[3.5rem]">Nom</label>
                    <input type="text" name="nom" placeholder="Nom en majuscule"
                           value="{{ old('nom') }}"
                           class="flex-1 border-0 outline-none focus:ring-0 text-[0.78rem]" required>
                </div>
                @error('nom') <small class="text-white text-[0.65rem] font-bold">{{ $message }}</small> @enderror

                {{-- Prénom --}}
                <div class="flex items-center bg-white rounded-[0.6rem] px-[0.8rem] py-[0.55rem] mb-2 gap-2 @error('prenom') border-2 border-red-500 @enderror">
                    <label class="text-[0.78rem] font-bold text-slate-800 min-w-[3.5rem]">Prénom</label>
                    <input type="text" name="prenom" placeholder="Prénom en majuscule"
                           value="{{ old('prenom') }}"
                           class="flex-1 border-0 outline-none focus:ring-0 text-[0.78rem]" required>
                </div>
                @error('prenom') <small class="text-white text-[0.65rem] font-bold">{{ $message }}</small> @enderror

                {{-- Email --}}
                <div class="flex items-center bg-white rounded-[0.6rem] px-[0.8rem] py-[0.55rem] mb-2 gap-2 @error('email') border-2 border-red-500 @enderror">
                    <label class="text-[0.78rem] font-bold text-slate-800 min-w-[3.5rem]">Email</label>
                    <input type="email" name="email" placeholder="votre adresse email"
                           value="{{ old('email') }}"
                           class="flex-1 border-0 outline-none focus:ring-0 text-[0.78rem]" required>
                </div>
                @error('email') <small class="text-white text-[0.65rem] font-bold">{{ $message }}</small> @enderror

                {{-- Pays --}}
                <div class="flex items-center bg-white rounded-[0.6rem] px-[0.8rem] py-[0.55rem] mb-2 gap-2 @error('pays') border-2 border-red-500 @enderror">
                    <label class="text-[0.78rem] font-bold text-slate-800 min-w-[3.5rem]">Pays</label>
                    <input type="text" name="pays" placeholder="votre pays"
                        value="{{ old('pays') }}"
                        class="flex-1 border-0 outline-none focus:ring-0 text-[0.78rem]" required>
                </div>
                @error('pays') <small class="text-white text-[0.65rem] font-bold">{{ $message }}</small> @enderror
                                {{-- Téléphone Mobile --}}
                <div class="grid grid-cols-[90px_1fr] gap-2 mb-2">
    <div class="bg-white rounded-[0.6rem] px-[0.55rem] py-[0.55rem] flex items-center">
        <input type="text" name="indicatif_pays" id="indicatif" placeholder="ex. +221"
               value="{{ old('indicatif_pays') }}" maxlength="6" inputmode="tel"
               class="border-0 outline-none focus:ring-0 text-[0.78rem] font-bold text-center w-full" required>
    </div>
    <div class="bg-white rounded-[0.6rem] px-[0.8rem] py-[0.55rem]">
        <input type="tel" name="telephone" id="telephone" placeholder="Téléphone Mobile"
               value="{{ old('telephone') }}"
               class="border-0 outline-none focus:ring-0 text-[0.78rem] w-full" required>
    </div>
</div>
@error('telephone') <small class="text-white text-[0.65rem] font-bold">{{ $message }}</small> @enderror

{{-- Confirmer Mobile --}}
<div class="grid grid-cols-[90px_1fr] gap-2 mb-2">
    <div class="bg-white rounded-[0.6rem] px-[0.55rem] py-[0.55rem] flex items-center">
        <input type="text" name="indicatif_confirmation" id="indicatif_confirmation" placeholder="ex. +221"
               value="{{ old('indicatif_confirmation') }}" maxlength="6" inputmode="tel"
               class="border-0 outline-none focus:ring-0 text-[0.78rem] font-bold text-center w-full" required>
    </div>
    <div class="bg-white rounded-[0.6rem] px-[0.8rem] py-[0.55rem]">
        <input type="tel" name="telephone_confirmation" id="telephone_confirmation" placeholder="Confirmer Mobile"
               value="{{ old('telephone_confirmation') }}"
               class="border-0 outline-none focus:ring-0 text-[0.78rem] w-full" required>
    </div>
</div>
@error('telephone_confirmation') <small class="text-white text-[0.65rem] font-bold">{{ $message }}</small> @enderror

                {{-- Message confirmation --}}
                <div id="waitingMessage" class="text-center text-white text-[0.7rem] font-bold py-[0.3rem]">
                    ⏳ Veuillez confirmer votre numéro de téléphone
                </div>

                {{-- Message d'erreur --}}
                <div id="confirmationError" class="hidden text-center text-red-200 text-[0.72rem] font-bold">
                    ⚠️ Les deux numéros ne correspondent pas
                </div>

                {{-- Bouton --}}
                <button type="submit" id="submitBtn"
                        class="hidden w-full bg-white text-[#f24c21] font-black text-base p-[0.9rem] rounded-[0.7rem] border-0 uppercase tracking-wider cursor-pointer mt-[0.8rem]">
                    JE M'INSCRIS À LA RÉUNION
                </button>
            </div>
        </form>

    </div>
</div>

{{-- ===== SCRIPT DU FORMULAIRE (confirmation du téléphone) — SÉPARÉ DU POPUP ===== --}}
<script>
(function () {
    var tel        = document.getElementById('telephone');
    var telConfirm = document.getElementById('telephone_confirmation');
    var submitBtn  = document.getElementById('submitBtn');
    var errorBox   = document.getElementById('confirmationError');
    var waitingMsg = document.getElementById('waitingMessage');

    if (!tel || !telConfirm || !submitBtn) {
        console.warn("Formulaire d'inscription : un ou plusieurs champs sont introuvables.");
        return;
    }

    function show(el, visible) {
        if (!el) return;
        el.classList.toggle('hidden', !visible);
    }

    function check() {
        var a = tel.value.trim();
        var b = telConfirm.value.trim();

        if (a && b) {
            var match = (a === b);
            show(submitBtn, match);
            show(waitingMsg, false);
            show(errorBox, !match);
        } else {
            show(submitBtn, false);
            show(waitingMsg, true);
            show(errorBox, false);
        }
    }

    tel.addEventListener('input', check);
    telConfirm.addEventListener('input', check);
    check();
})();
</script>

</body>
</html>