<!DOCTYPE html>
<html>
<head>
    <title>CineNotas</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">
    <div class="container mx-auto p-4">
       <div class="max-w-4xl mx-auto">
    
    <h1 class="text-4xl font-bold text-gray-800 mb-6">
        🎬 CineNotas
    </h1>

    <p class="text-gray-600 mb-8">
        Página de teste para validar Tailwind + Blade
    </p>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        
        <!-- Card Filme -->
        <div class="bg-white shadow-lg rounded-xl p-5">
            <h2 class="text-xl font-semibold text-gray-800">
                Vingadores: Ultimato
            </h2>

            <p class="text-gray-500 mt-2">
                Um dos maiores filmes da Marvel com batalha épica.
            </p>

            <div class="flex items-center justify-between mt-4">
                <span class="text-yellow-500 font-bold text-lg">
                    ⭐ 4.8
                </span>

                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                    Ver detalhes
                </button>
            </div>
        </div>

        <!-- Card Filme -->
        <div class="bg-white shadow-lg rounded-xl p-5">
            <h2 class="text-xl font-semibold text-gray-800">
                Interestelar
            </h2>

            <p class="text-gray-500 mt-2">
                Uma jornada épica pelo espaço e pelo tempo.
            </p>

            <div class="flex items-center justify-between mt-4">
                <span class="text-yellow-500 font-bold text-lg">
                    ⭐ 4.9
                </span>

                <button class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
                    Avaliar
                </button>
            </div>
        </div>

    </div>

</div>
    </div>
</body>
</html>