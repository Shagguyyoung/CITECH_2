@extends('dashboard.layouts.dashboard')

@section('title', 'Voir les Fichiers')

@section('content')

<div class="px-6 py-4 border-b flex justify-between items-center">
    <h2 class="text-xl font-semibold text-gray-800">Liste des fichiers</h2>
</div>

<div class="overflow-x-auto mt-4">
    <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Classes Des auditeurs concernés</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Titre</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Description</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Fichier</th>
                <th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Action</th>
            </tr>
        </thead>

        <tbody class="bg-white divide-y divide-gray-200">
            @foreach($fichiers as $fichier)
            <tr class="hover:bg-gray-50">
                <td class="px-6 py-3">
                    @foreach($fichier->classes as $classe)
                        <span class="inline-block bg-purple-100 text-purple-800 text-xs px-2 py-1 rounded-full mr-1 mb-1">
                            {{ $classe->nom }}
                        </span>
                    @endforeach
                </td>
                <td class="px-6 py-3">{{ $fichier->titre }}</td>
                <td class="px-6 py-3">{{ Str::limit($fichier->texte, 50) }}</td>
               <td class="px-6 py-3">
                    @if($fichier->file_path)
                        <a href="{{ asset('fichiers/' . $fichier->file_path) }}"
                        class="text-blue-600 hover:underline"
                        target="_blank"
                        download="{{ $fichier->titre }}">
                            Voir / Télécharger
                        </a>
                    @else
                        <span class="text-gray-400">N/A</span>
                    @endif
                </td>





            </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection
