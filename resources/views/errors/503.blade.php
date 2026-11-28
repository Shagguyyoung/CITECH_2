<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <meta http-equiv="refresh" content="30" />
  <title>Maintenance en cours</title>
  <!-- Tailwind CDN -->
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @keyframes spin-slow { to { transform: rotate(360deg); } }
    .spin-slow { animation: spin-slow 6s linear infinite; }
  </style>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center">
  <main class="max-w-4xl w-full p-6">
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

      <!-- Message section -->
      <section class="p-10 flex flex-col justify-center space-y-6">
        <div>
          <h1 class="text-6xl font-extrabold text-blue-600">503</h1>
          <h2 class="mt-2 text-2xl font-semibold text-gray-800">Maintenance en cours</h2>
          <p class="mt-3 text-gray-600">Le site est en cours de mise à jour. Il sera de nouveau disponible dans quelques minutes. Cette page se recharge automatiquement.</p>
        </div>

        <div class="flex flex-wrap gap-3">
          <button onclick="location.reload()" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">Réessayer</button>
        </div>

        <div class="text-sm text-gray-500 mt-2">Code : <span class="font-medium">503_MAINTENANCE</span></div>
      </section>

      <!-- Illustration -->
      <aside class="hidden md:flex items-center justify-center bg-gradient-to-br from-blue-50 to-white p-8">
        <div class="text-center">
          <div class="inline-block p-6 bg-white rounded-full shadow">
            <!-- Icon: engrenage -->
            <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 text-blue-500 spin-slow" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
              <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
            </svg>
          </div>
          <p class="mt-6 text-gray-600">Mise à jour en cours…</p>
        </div>
      </aside>
    </div>
  </main>
</body>
</html>
