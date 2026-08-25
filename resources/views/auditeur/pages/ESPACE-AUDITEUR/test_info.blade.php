@extends('citech.layouts.app')

@section('title', 'Accueil')

@section('content')

<div class="min-h-screen bg-gray-50 font-sans">
    <!-- entête de la page -->
    <header class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col md:flex-row items-center justify-between gap-4">
            <div>
                <img src="{{ asset('assets/upload/img/logo-1.jpeg') }}" class="h-16 w-auto object-contain" alt="Logo">
            </div>
            <div class="text-[#f24c21] font-bold md:text-2xl text-xl text-center">
                Executive Master of Engineering
            </div>
            <div class="hidden md:block">
                <img src="{{ asset('assets/upload/img/logo-1.jpeg') }}" class="h-16 w-auto object-contain opacity-0" alt="">
            </div>
        </div>
    </header>

    <!-- ************MAIN*************** -->
    <main class="max-w-3xl mx-auto px-6 py-12">
        <div class="bg-white rounded-xl shadow-lg p-8 border border-gray-200 text-center">
            <div class="w-20 h-20 bg-[#f24c21] rounded-full flex items-center justify-center mx-auto mb-6 shadow-md">
                <i class="fas fa-check text-white text-4xl"></i>
            </div>
            
            <h1 class="text-2xl font-bold text-gray-800 mb-6">Candidature Déposée</h1>
            
            <div class="text-gray-600 space-y-4 text-lg">
                <p>
                    Vous venez de terminer avec succès votre dépôt de candidature.
                </p>
                <p>
                    Vous recevrez directement la décision du Jury d'admission par mail et dans votre Extranet candidat dans les meilleurs délais.
                </p>
            </div>

            <div class="mt-12 pt-8 border-t border-gray-100">
                <p class="font-bold text-gray-800">L'équipe du recrutement et des admissions</p>
                <p class="font-bold text-[#f24c21] mt-1">CITech</p>
                
                <div class="mt-6">
                    <a href="https://citech.blearn.net" class="inline-flex items-center gap-2 text-gray-500 hover:text-[#f24c21] transition-colors">
                        <i class="fas fa-globe"></i>
                        citech.blearn.net
                    </a>
                </div>
            </div>
        </div>
    </main>
</div>

@endsection