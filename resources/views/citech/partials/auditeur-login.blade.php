<div class="w-[88%] mx-auto mt-10 py-6 px-6 bg-white border-y-2 border-[#f24c21] rounded-lg shadow-md">
    <div class="flex flex-col sm:flex-row items-end justify-between gap-6">
        <span class="font-semibold text-gray-800 text-sm">Espace Auditeurs</span>

        <form method="POST" action="{{ route('auditeur.login.submit') }}" class="flex flex-col sm:flex-row items-end gap-4">
            @csrf

            <!-- Champ Matricule -->
            <div>
                <label for="matricule" class="block text-xs italic text-[#f24c21] mb-1">Identifiant</label>
                <input type="text"
                       id="matricule"
                       name="matricule"
                       value="{{ old('matricule') }}"
                       class="w-40 sm:w-48 px-3 py-2 border-2 border-[#f24c21] rounded-md outline-none focus:ring-2 focus:ring-[#f24c21] transition"
                       placeholder="Votre matricule"
                       required
                       autofocus>
                @error('matricule')
                    <span class="block text-xs text-red-500 mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Champ Mot de passe -->
            <div>
                <label for="mot_de_passe" class="block text-xs italic text-[#f24c21] mb-1">Mot de passe</label>
                <input type="password"
                       id="mot_de_passe"
                       name="mot_de_passe"
                       class="w-40 sm:w-48 px-3 py-2 border-2 border-[#f24c21] rounded-md outline-none focus:ring-2 focus:ring-[#f24c21] transition"
                       placeholder="••••••••"
                       required>
                @error('mot_de_passe')
                    <span class="block text-xs text-red-500 mt-1">{{ $message }}</span>
                @enderror
            </div>

            <!-- Bouton de connexion -->
            <button type="submit"
                    class="w-12 h-12 sm:w-14 sm:h-14 bg-[#f24c21] rounded-full flex items-center justify-center shadow-lg hover:bg-orange-600 hover:scale-105 active:scale-95 transition-all duration-200 cursor-pointer"
                    aria-label="Se connecter">
                <i class="fas fa-wifi text-white text-xl"></i>
            </button>
        </form>
    </div>

    <!-- Message de succès -->
    @if(session('success'))
        <div class="mt-4 p-3 bg-green-100 border border-green-400 text-green-700 rounded-md flex items-center gap-2">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Messages d'erreur -->
    @if($errors->any() && !$errors->has('matricule') && !$errors->has('mot_de_passe'))
        <div class="mt-4 p-3 bg-red-100 border border-red-400 text-red-700 rounded-md">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)
                    <li class="text-sm">{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</div>
