@extends('citech.layouts.app')

@section('title', 'Accueil')

@section('content')

<!-- entête de la page -->
<header class="m-9 ">
    <div class="flex flex-col md:flex-row items-start justify-between gap-4 pb-6% w-full">
        <div class="">
            <img src="{{ asset('assets/upload/img/logo-1.jpeg') }}"  class="w-16 md:w-[35%] object-contain" alt="">
        </div>
        <div class="text-[#f24c21] font-bold md:text-3xl text-xl w-[60%]">Executive Master of Engineering</div>
        <div class="flex justify-end">
            <img src="{{ asset('assets/upload/img/logo-1.jpeg') }}"  class="w-16 md:w-[35%]   object-contain" alt="">
        </div>
    </div>
    <div class="flex flex-col justify-around py-9 md:flex-row items-center">
        <div class="text-blue-950 font-bold">
            <span>TEST D'ADMISSION</span>
            <br>
            <span>ETAPE 2 : QUESTIONNAIRE</span>
        </div>
        <div class="text-blue-900 font-bold"><h5>Bienvenue <strong>Djety Jean Konan Philippe Mondesir</strong></h5></div>
    </div>
</header>
<div><div class="flex items-center justify-center text-blue-950 text-5xl font-bold"><h1 id="timer"></h1></div></div>
<div class="flex items-center justify-center pt-6"><span class="text-3xl text-blue-950 font-bold">Organisation personnelle</span></div>
<br>

<!-- le corps de la page -->

<main class="px-4 md:px-8 my-6 md:my-9">
<form action="" id="quizForm">
    <!-- PREMIRE PAGE -->
<div class="question-page">
    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 1</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Niveau d'entrée</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 2</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Motivation principale</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 3</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Financement de mon Master</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 4</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">temps de travail à consacrer au Master</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>
</div>

    <!-- DEUXIEME PAGE -->
     <div class="question-page hidden">
<div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 5</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Niveau d'entrée</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 6</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Motivation principale</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 7</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Financement de mon Master</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 8</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">temps de travail à consacrer au Master</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>
</div>

<!-- *******************TROISIEME PAGE************** -->
 <!-- //************************************ */ -->
 <div class="question-page hidden">
 <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 9</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Niveau d'entrée</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 10</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Motivation principale</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 11</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Financement de mon Master</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 12</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">temps de travail à consacrer au Master</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>
</div>

<!-- QUATRIEME PAGE -->
 <div class="question-page hidden">
 <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 13</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Niveau d'entrée</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 14</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Motivation principale</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 15</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Financement de mon Master</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 16</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">temps de travail à consacrer au Master</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>
</div>
<!-- CINQUIEME PAGE -->
 <div class="question-page hidden">
 <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 17</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Niveau d'entrée</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 18</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Motivation principale</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 19</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">Financement de mon Master</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>

    <div class="text-blue-950 w-full max-w-3xl mx-auto">
        <h1 class="w-full bg-blue-950 text-white py-2 px-3 
                       text-base md:text-xl font-semibold 
                       shadow-xl rounded">Question 20</h1>
        <label for="" class="font-bold block mt-4 mb-2 text-sm md:text-bas">temps de travail à consacrer au Master</label>
        <div class="space-y-2 text-sm md:text-base">
                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>A. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>B. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>C. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>

                <label class="flex items-start gap-2">
                    <input type="checkbox" class="mt-1">
                    <span>D. J'ai un diplôme universitaire de niveau BAC+3 ou plus</span>
                </label>
            </div>
    </div>
</div>
    <br>
    <div class="flex justify-start mt-6">
    <button type="button"
        class="bg-blue-950 border-2 shadow-lg rounded text-white
               px-6 py-2
               hover:bg-blue-900 transition" id="nextBtn">
        Suivant
    </button>
</div>
</form>
</main>

<!-- JAVASCRIPT -->
<script>
const DURATION = 40 * 60 * 1000; // 40 minutes en ms
let interval;

// 🔹 Initialisation
function initTimer() {
    let endTime = localStorage.getItem("endTime");

    // Si aucune fin enregistrée → on crée une nouvelle
    if (!endTime) {
        endTime = Date.now() + DURATION;
        localStorage.setItem("endTime", endTime);
    }

    startTimer(endTime);
}

function startTimer(endTime) {
    interval = setInterval(() => {
        const remaining = endTime - Date.now();

        if (remaining <= 0) {
            clearInterval(interval);
            document.getElementById("timer").innerText = "00:00";
            localStorage.removeItem("endTime");
            alert("⏰ Temps écoulé !");
            return;
        }

        const minutes = Math.floor(remaining / 1000 / 60);
        const seconds = Math.floor((remaining / 1000) % 60);

        document.getElementById("timer").innerText =
            `${minutes.toString().padStart(2, "0")}:${seconds.toString().padStart(2, "0")}`;
    }, 1000);
}

function reset() {
    clearInterval(interval);
    localStorage.removeItem("endTime");

    const newEndTime = Date.now() + DURATION;
    localStorage.setItem("endTime", newEndTime);

    startTimer(newEndTime);
}

// 🔥 Lancement automatique
initTimer();

</script>

<!-- script pour cacher les questions -->
 <script>
    const pages = document.querySelectorAll('.question-page');
    const nextBtn = document.getElementById('nextBtn');

    let currentPage = 0;

    nextBtn.addEventListener('click', () => {
        pages[currentPage].classList.add('hidden');
        currentPage++;

        if (currentPage < pages.length) {
            pages[currentPage].classList.remove('hidden');
        } else {
            nextBtn.textContent = "Terminer";
            nextBtn.disabled = true;
        }
    });
</script>


@endsection