<header class="absolute top-0 left-0 right-0 z-10">

    <nav class="flex justify-between items-center px-4 sm:px-0 py-3 sm:py-4 max-w-7xl mx-auto border-b border-white/50">
        <a href="/" class="text-lg sm:text-xl font-semibold text-white hover:text-gray-100 transition-colors">
            Delta-Turnitin
        </a>

        {{-- Usuarios sin autenticar--}}
        @guest
            <a href="/login"
               class="text-xs font-semibold sm:text-sm text-zinc-300 hover:text-white transition-colors border border-zinc-700 px-3 py-2 sm:px-4 rounded-lg hover:border-white">
                Iniciar Sesión
            </a>
        @endguest

        @auth
            <div class="flex items-center gap-3">
                <a href="{{ url('/document') }}"
                   class="text-xs font-semibold sm:text-sm text-zinc-300 hover:text-white transition-colors px-3 py-2">
                    Enviar Reporte
                </a>

                <!-- Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="text-xs font-semibold sm:text-sm text-zinc-300 hover:text-white transition-colors border border-zinc-700 px-3 py-2 sm:px-4 rounded-lg hover:border-white">
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        @endauth
    </nav>
</header>
