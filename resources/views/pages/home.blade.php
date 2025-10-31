@extends('layouts.app')

@section('content')
    <!-- Hero Section Full Screen -->
    <section
        class="relative min-h-[calc(100vh-5rem)] flex items-center justify-center bg-linear-to-br from-slate-900 via-[#247293] to-[#379fd6] overflow-hidden">
        <!-- Background Image con overlay -->
        <div
            class="absolute inset-0 bg-[url('https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80')] bg-cover bg-center bg-no-repeat opacity-20">
        </div>

        <!-- Contenido principal con animación fade in -->
        <div class="relative max-w-6xl mx-auto px-4 text-center z-10 opacity-0 animate-[fadeIn_1.5s_ease-in-out_forwards]">
            <!-- Título con animación de entrada -->
            <h1 class="text-5xl md:text-7xl lg:text-8xl font-bold text-white mb-8 leading-tight">
                {{ __('messages.hero_title') }}
            </h1>

            <!-- Subtítulo con animación escalonada -->
            <p
                class="text-xl md:text-2xl text-gray-300 max-w-4xl mx-auto mb-12 leading-relaxed opacity-0 animate-[fadeIn_1.5s_ease-in-out_0.3s_forwards]">
                {{ __('messages.hero_subtitle') }}
            </p>

            <div
                class="flex flex-col sm:flex-row gap-6 justify-center items-center opacity-0 animate-[fadeIn_1.5s_ease-in-out_0.6s_forwards]">
                <!-- Botón secundario opcional -->
                <a href="{{ url('/contacto') }}"
                    class="group inline-flex items-center px-10 py-5 border-2 border-white text-white font-bold text-lg rounded-2xl hover:bg-white hover:text-[#247293] transform hover:-translate-y-2 transition-all duration-500">
                    {{ __('messages.contact') }}
                    <svg class="w-6 h-6 ml-3 transform group-hover:scale-110 transition-transform duration-300" fill="none"
                        stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6">
                        </path>
                    </svg>
                </a>

                <a href="#technologies"
                    class="group inline-flex items-center px-10 py-5 border-2 border-white text-white font-bold text-lg rounded-2xl hover:bg-white hover:text-[#247293] transform hover:-translate-y-2 transition-all duration-500">
                    {{ __('messages.technologies') }}
                    <svg class="w-6 h-6 ml-3 transform group-hover:scale-110 transition-transform duration-300"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6">
                        </path>
                    </svg>
                </a>
            </div>
        </div>


    </section>




    <x-logos-scroll-infinito />

    <style>
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endsection
