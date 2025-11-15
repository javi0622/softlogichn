@extends('layouts.app')

@section('content')
    <section class="min-h-screen">

        <x-vertical-services-nav />



        <div class="fixed bottom-4 left-1/2 transform -translate-x-1/2 z-40 animate-bounce opacity-70">
            <div class="flex flex-col items-center">
                <span class="text-sm text-[#247293] font-medium mb-2">{{ __('messages.scroll_down') }}</span>
                <div class="w-6 h-10 border-2 border-[#247293] rounded-full flex justify-center">
                    <div class="w-1 h-3 bg-[#247293] rounded-full mt-2 animate-pulse"></div>
                </div>
            </div>
        </div>

        <!-- Servicio 1 -->
        <div class="min-h-[calc(100vh-5rem)] flex items-center justify-center bg-white opacity-0 transform translate-y-10 transition-all duration-1000"
            data-scroll>
            <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Imagen -->
                <div class="order-1 lg:order-1 opacity-0 transform -translate-x-10 transition-all duration-700 delay-300"
                    data-scroll-image>
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                            alt="Systems Analysis" class="rounded-2xl shadow-2xl">
                        <div class="absolute inset-0 bg-linear-to-r from-[#247293] to-transparent opacity-10 rounded-2xl">
                        </div>
                    </div>
                </div>

                <!-- Texto -->
                <div class="order-2 lg:order-2 opacity-0 transform translate-x-10 transition-all duration-700 delay-500"
                    data-scroll-text>
                    <h3 class="font-bold text-4xl text-gray-900 mb-6">{{ __('messages.analysis') }}</h3>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        {{ __('messages.analysis_text') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Servicio 2 -->
        <div class="min-h-[calc(100vh-5rem)] flex items-center justify-center bg-gray-50 opacity-0 transform translate-y-10 transition-all duration-1000"
            data-scroll>
            <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Texto -->
                <div class="order-2 lg:order-1 opacity-0 transform -translate-x-10 transition-all duration-700 delay-300"
                    data-scroll-text>
                    <h3 class="font-bold text-4xl text-gray-900 mb-6">{{ __('messages.custom_software') }}</h3>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        {{ __('messages.custom_software_text') }}
                    </p>
                </div>

                <!-- Imagen -->
                <div class="order-1 lg:order-2 opacity-0 transform translate-x-10 transition-all duration-700 delay-500"
                    data-scroll-image>
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1555066931-4365d14bab8c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                            alt="Custom Software" class="rounded-2xl shadow-2xl">
                        <div class="absolute inset-0 bg-linear-to-l from-[#247293] to-transparent opacity-10 rounded-2xl">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Servicio 3 -->
        <div class="min-h-[calc(100vh-5rem)] flex items-center justify-center bg-white opacity-0 transform translate-y-10 transition-all duration-1000"
            data-scroll>
            <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Imagen -->
                <div class="order-1 lg:order-1 opacity-0 transform -translate-x-10 transition-all duration-700 delay-300"
                    data-scroll-image>
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2015&q=80"
                            alt="Systems Integration" class="rounded-2xl shadow-2xl">
                        <div class="absolute inset-0 bg-linear-to-r from-[#247293] to-transparent opacity-10 rounded-2xl">
                        </div>
                    </div>
                </div>

                <!-- Texto -->
                <div class="order-2 lg:order-2 opacity-0 transform translate-x-10 transition-all duration-700 delay-500"
                    data-scroll-text>
                    <h3 class="font-bold text-4xl text-gray-900 mb-6">{{ __('messages.integration') }}</h3>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        {{ __('messages.integration_text') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Servicio 4 -->
        <div class="min-h-[calc(100vh-5rem)] flex items-center justify-center bg-gray-50 opacity-0 transform translate-y-10 transition-all duration-1000"
            data-scroll>
            <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Texto -->
                <div class="order-2 lg:order-1">
                    <h3 class="font-bold text-4xl text-gray-900 mb-6">{{ __('messages.development_movile') }}</h3>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        {{ __('messages.development_movile_text') }}
                    </p>
                </div>

                <!-- Imagen -->
                <div class="order-1 lg:order-2">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                            alt="Mobile Development" class="rounded-2xl shadow-2xl">
                        <div class="absolute inset-0 bg-linear-to-l from-[#247293] to-transparent opacity-10 rounded-2xl">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Servicio 5 -->
        <div class="min-h-[calc(100vh-5rem)] flex items-center justify-center bg-white opacity-0 transform translate-y-10 transition-all duration-1000"
            data-scroll>
            <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Imagen -->
                <div class="order-1 lg:order-1">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1467232004584-a241de8bcf5d?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2069&q=80"
                            alt="Web Design" class="rounded-2xl shadow-2xl">
                        <div class="absolute inset-0 bg-linear-to-r from-[#247293] to-transparent opacity-10 rounded-2xl">
                        </div>
                    </div>
                </div>

                <!-- Texto -->
                <div class="order-2 lg:order-2">
                    <h3 class="font-bold text-4xl text-gray-900 mb-6">{{ __('messages.web_design') }}</h3>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        {{ __('messages.web_design_text') }}
                    </p>
                </div>
            </div>
        </div>

        <!-- Servicio 6 -->
        <div class="min-h-[calc(100vh-5rem)] flex items-center justify-center bg-gray-50 opacity-0 transform translate-y-10 transition-all duration-1000"
            data-scroll>
            <div class="max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <!-- Texto -->
                <div class="order-2 lg:order-1">
                    <h3 class="font-bold text-4xl text-gray-900 mb-6">{{ __('messages.it_outsourcing') }}</h3>
                    <p class="text-xl text-gray-600 leading-relaxed">
                        {{ __('messages.it_outsourcing_text') }}
                    </p>
                </div>

                <!-- Imagen -->
                <div class="order-1 lg:order-2">
                    <div class="relative">
                        <img src="https://images.unsplash.com/photo-1522071820081-009f0129c71c?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80"
                            alt="IT Outsourcing" class="rounded-2xl shadow-2xl">
                        <div class="absolute inset-0 bg-linear-to-l from-[#247293] to-transparent opacity-10 rounded-2xl">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


    <script>
        // Intersection Observer para animaciones al hacer scroll
        const observerOptions = {
            threshold: 0.3,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    // Animación para la sección completa
                    if (entry.target.hasAttribute('data-scroll')) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }

                    // Animación para imágenes
                    if (entry.target.hasAttribute('data-scroll-image')) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateX(0)';
                    }

                    // Animación para texto
                    if (entry.target.hasAttribute('data-scroll-text')) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateX(0)';
                    }
                }
            });
        }, observerOptions);

        // Observar todos los elementos con data attributes
        document.querySelectorAll('[data-scroll], [data-scroll-image], [data-scroll-text]').forEach(el => {
            observer.observe(el);
        });

        // Ocultar indicador de scroll después de empezar a scrollear
        let scrollTimer;
        window.addEventListener('scroll', () => {
            const scrollIndicator = document.querySelector('.fixed.bottom-8');
            if (scrollIndicator) {
                scrollIndicator.style.opacity = '0.3';

                clearTimeout(scrollTimer);
                scrollTimer = setTimeout(() => {
                    scrollIndicator.style.opacity = '0';
                }, 2000);
            }
        });



        document.querySelectorAll('.nav-dot').forEach((dot, index) => {
            dot.addEventListener('click', () => {
                const sections = document.querySelectorAll('[data-scroll]');
                if (sections[index]) {
                    sections[index].scrollIntoView({
                        behavior: 'smooth',
                        block: 'center'
                    });
                }
            });
        });

        // Actualizar nav activo al hacer scroll
        const navDots = document.querySelectorAll('.nav-dot');
        const sections = document.querySelectorAll('[data-scroll]');

        const navObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const index = Array.from(sections).indexOf(entry.target);

                    // Remover clase activa de todos
                    navDots.forEach(dot => {
                        dot.querySelector('div').classList.remove('bg-[#247293]', 'w-4', 'h-4');
                        dot.querySelector('div').classList.add('bg-gray-400', 'w-3', 'h-3');
                    });

                    // Agregar clase activa al dot correspondiente
                    if (navDots[index]) {
                        navDots[index].querySelector('div').classList.remove('bg-gray-400', 'w-3', 'h-3');
                        navDots[index].querySelector('div').classList.add('bg-[#247293]', 'w-4', 'h-4');
                    }
                }
            });
        }, {
            threshold: 0.5,
            rootMargin: '-20% 0px -20% 0px'
        });

        // Observar todas las secciones
        sections.forEach(section => {
            navObserver.observe(section);
        });
    </script>
@endsection
