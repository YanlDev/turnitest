<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="absolute top-0 left-0 right-0 z-10">
    <nav class="flex justify-between items-center px-4 sm:px-0 py-3 sm:py-4 max-w-7xl mx-auto border-b border-white/50">
        <a href="/" class="text-lg sm:text-xl font-semibold text-white hover:text-gray-100 transition-colors">
            Delta-Turnitin
        </a>
        <a href="#"
           class="text-xs font-semibold sm:text-sm text-zinc-300 hover:text-white transition-colors border border-zinc-700 px-3 py-2 sm:px-4 rounded-lg hover:border-white">
            Iniciar Sesión
        </a>
    </nav>
</header>

<main>
    <section class="relative min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat"
             style="background-image: linear-gradient(rgba(0, 0, 0, 0.6), rgba(0, 0, 0, 0.6)), url('{{ Vite::asset('resources/images/turnitin-hero.png') }}');">
        <div class="text-center text-white px-4 sm:px-6 max-w-4xl mx-auto">

            <!-- Main Title -->
            <h1 class="text-4xl sm:text-5xl md:text-6xl lg:text-7xl font-bold mb-6 leading-tight">
                Reportes de <span class="text-blue-600">Turnitin</span><br>
                Instantáneos
            </h1>

            <!-- Subtitle -->
            <div class="space-y-4 mb-8">
                <p class="text-lg sm:text-xl md:text-2xl text-gray-200 leading-relaxed">
                    Obtén tu análisis de similitud <strong class="text-white">sin depositar tu documento</strong> en la
                    base de datos.
                </p>
                <p class="text-base sm:text-lg text-gray-300">
                    Proceso 100% confidencial.
                </p>
                <p class="text-2xl sm:text-3xl font-semibold text-blue-500">
                    S/ 15. <span class="text-white text-lg sm:text-xl">Rápido, confiable y profesional.</span>
                </p>
            </div>

            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center mb-12">
                <button
                    class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-8 py-4 rounded-lg transition-all duration-200 transform hover:scale-105">
                    Solicitar Reporte Ahora
                </button>
                <button
                    class="bg-transparent border border-white/30 hover:border-white text-white font-semibold px-8 py-4 rounded-lg transition-all duration-200 backdrop-blur-sm">
                    Ver Proceso
                </button>
            </div>

        </div>
    </section>

    <!-- Proceso de Revisión -->
    <section class="py-16 sm:py-20 bg-zinc-950">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="text-center mb-12 sm:mb-16">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-white mb-4">
                    Cómo Funciona
                </h2>
                <p class="text-lg sm:text-xl text-gray-400 max-w-2xl mx-auto">
                    Obtén tu reporte de originalidad en 3 simples pasos.
                    Proceso rápido y completamente confidencial.
                </p>
            </div>

            <!-- Steps Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 lg:gap-12">

                <!-- Paso 1 -->
                <div class="text-center relative">
                    <div class="w-full h-64 bg-gray-800 rounded-lg overflow-hidden relative">
                        <!-- Badge -->
                        <span
                            class="absolute top-1 left-1 bg-blue-600/70 text-white text-sm font-semibold px-4 py-1 rounded-md shadow-md">
                        Paso 1
                    </span>
                        <img
                            src="https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                            alt="Login y Pago"
                            class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl sm:text-2xl font-semibold text-white mb-3 mt-6">
                        Inicia Sesión y Paga
                    </h3>
                    <p class="text-gray-400 text-sm sm:text-base leading-relaxed">
                        Regístrate o inicia sesión en tu cuenta. Realiza el pago seguro de S/ 15
                        para activar el servicio de análisis.
                    </p>
                </div>

                <!-- Paso 2 -->
                <div class="text-center relative">
                    <div class="w-full h-64 bg-gray-800 rounded-lg overflow-hidden relative">
                        <!-- Badge -->
                        <span
                            class="absolute top-1 left-1 bg-blue-600/70 text-white text-sm font-semibold px-4 py-1 rounded-md shadow-md">
                        Paso 2
                    </span>
                        <img
                            src="https://images.unsplash.com/photo-1554224155-6726b3ff858f?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                            alt="Subir Documento"
                            class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl sm:text-2xl font-semibold text-white mb-3 mt-6">
                        Llena el Formulario
                    </h3>
                    <p class="text-gray-400 text-sm sm:text-base leading-relaxed">
                        Completa tus datos y adjunta tu documento académico
                        en formato DOC, DOCX o PDF de forma segura.
                    </p>
                </div>

                <!-- Paso 3 -->
                <div class="text-center relative">
                    <div class="w-full h-64 bg-gray-800 rounded-lg overflow-hidden relative">
                        <!-- Badge -->
                        <span
                            class="absolute top-1 left-1 bg-blue-600/70 text-white text-sm font-semibold px-4 py-1 rounded-md shadow-md">
                        Paso 3
                    </span>
                        <img
                            src="https://images.unsplash.com/photo-1596526131083-e8c633c948d2?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                            alt="Recibir Reporte"
                            class="w-full h-full object-cover">
                    </div>
                    <h3 class="text-xl sm:text-2xl font-semibold text-white mb-3 mt-6">
                        Recibe tu Reporte
                    </h3>
                    <p class="text-gray-400 text-sm sm:text-base leading-relaxed">
                        Espera aproximadamente 20 minutos y recibe el análisis detallado
                        de originalidad directamente en tu correo electrónico.
                    </p>
                </div>

            </div>

            <!-- CTA Bottom -->
            <div class="text-center mt-12 sm:mt-16">
                <button
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-4 rounded-lg transition-all duration-200 transform hover:scale-105">
                    Solicitar Reporte Ahora
                </button>
            </div>
        </div>
    </section>



</main>
</body>
</html>
