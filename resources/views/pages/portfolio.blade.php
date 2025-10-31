@extends('layouts.app')

@section('content')
    <section class="min-h-screen bg-white py-8">
        <div class="cards-container flex w-full min-h-[calc(90vh-5rem)] gap-4 px-4">

            <!-- Proyecto 1 -->
            <div class="project-card flex-1 bg-cover bg-center rounded-2xl cursor-pointer relative overflow-hidden"
                data-expanded="false" data-bg-image="{{ asset('images/cardMedical.jpg') }}">

                <!-- Preloader para la imagen -->
                <div
                    class="image-preloader absolute inset-0 bg-gray-200 rounded-2xl flex items-center justify-center z-0 transition-opacity duration-500">
                    <div
                        class="loading-spinner w-8 h-8 border-3 border-white border-t-transparent rounded-full animate-spin">
                    </div>
                </div>

                <x-project-card title="{{ __('messages.p_title1') }}"
                    shortDescription="{{ __('messages.p_short_description1') }}"
                    fullDescription="{{ __('messages.p_full_description1') }}" category="{{ __('messages.p_category1') }}"
                    categoryIcon='
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8V4m0 16v-4m8-4h4M4 12H0m16.364-6.364l2.828-2.828M5.808 18.192l-2.828 2.828m0-14.142l2.828 2.828M18.192 18.192l-2.828 2.828"></path>
                        </svg>
                    '
                    :technologies="['Laravel', 'Filament', 'PHP', 'Tailwind CSS', 'PayPal', 'MySQL']" :primaryButton="['text' => __('messages.see_project'), 'url' => '#']" :secondaryButton="['text' => __('messages.source_code'), 'url' => '#']" :carouselImages="[
                        asset('images/portfolio/medical1.png'),
                        asset('images/portfolio/medical2.png'),
                        asset('images/portfolio/medical3.png'),
                        asset('images/portfolio/medical4.png'),
                    ]" />
            </div>

            <!-- Proyecto 2 -->
            <div class="project-card flex-1 bg-cover bg-center rounded-2xl cursor-pointer relative overflow-hidden"
                data-expanded="false"
                data-bg-image="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80">

                <!-- Preloader para la imagen -->
                <div
                    class="image-preloader absolute inset-0 bg-gray-300 rounded-2xl flex items-center justify-center z-0 transition-opacity duration-500">
                    <div
                        class="loading-spinner w-8 h-8 border-3 border-white border-t-transparent rounded-full animate-spin">
                    </div>
                </div>

                <x-project-card title="{{ __('messages.p_title2') }}"
                    shortDescription="{{ __('messages.p_short_description2') }}"
                    fullDescription="{{ __('messages.p_full_description2') }}" category="{{ __('messages.p_category2') }}"
                    categoryIcon='
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    '
                    :technologies="['React', 'Bagisto', 'PostgreSQL', 'HTML', 'CSS', 'JavaScript']" :primaryButton="['text' => __('messages.see_project'), 'url' => '#']" :secondaryButton="['text' => __('messages.source_code'), 'url' => '#']" :carouselImages="[
                        asset('images/portfolio/bagisto1.png'),
                        asset('images/portfolio/bagisto2.png'),
                        asset('images/portfolio/bagisto3.png'),
                        asset('images/portfolio/bagisto4.png'),
                    ]" />
            </div>

            <!-- Proyecto 3 -->
            <div class="project-card flex-1 bg-cover bg-center rounded-2xl cursor-pointer relative overflow-hidden"
                data-expanded="false" data-bg-image="{{ asset('images/cardApps.jpg') }}">

                <!-- Preloader para la imagen -->
                <div
                    class="image-preloader absolute inset-0 bg-gray-400 rounded-2xl flex items-center justify-center z-0 transition-opacity duration-500">
                    <div
                        class="loading-spinner w-8 h-8 border-3 border-white border-t-transparent rounded-full animate-spin">
                    </div>
                </div>

                <x-project-card title="{{ __('messages.p_title3') }}"
                    shortDescription="{{ __('messages.p_short_description3') }}"
                    fullDescription="{{ __('messages.p_full_description3') }}" category="{{ __('messages.p_category3') }}"
                    categoryIcon='
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                        </svg>
                    '
                    :technologies="[
                        'React Native',
                        'Firebase',
                        'Redux',
                        'HealthKit API',
                        'Google location',
                        'Chart.js',
                        'Expo',
                    ]" :primaryButton="['text' => 'App Store', 'url' => '#']" :secondaryButton="['text' => 'Google Play', 'url' => '#']" :carouselImages="[
                        asset('images/portfolio/app1.png'),
                        asset('images/portfolio/app2.png'),
                        asset('images/portfolio/app3.png'),
                    ]" />
            </div>

        </div>
    </section>

    <style>
        .cards-container {
            align-items: stretch;
        }

        .project-card {
            position: relative;
            background-size: cover;
            background-position: center;
            min-height: 600px;
            /* Optimizar para transiciones suaves */
            transform: translateZ(0);
            backface-visibility: hidden;
            perspective: 1000px;
            will-change: transform, flex;
            /* Transición suave para el background-image */
            transition: flex 0.6s cubic-bezier(0.4, 0, 0.2, 1),
                opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1),
                transform 0.3s cubic-bezier(0.4, 0, 0.2, 1),
                background-image 0.8s ease-in-out;
        }

        /* Estado inicial - imagen cargando */
        .project-card.image-loading {
            background-image: none !important;
        }

        /* Estado final - imagen cargada */
        .project-card.image-loaded {
            background-image: var(--bg-image) !important;
        }

        /* Efectos hover mejorados - optimizados */
        .project-card:hover {
            transform: translateY(-5px) translateZ(0);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }

        /* Contenedor principal con hardware acceleration */
        .project-card>div {
            transform: translateZ(0);
            backface-visibility: hidden;
        }

        /* Estilos para el contenido expandido - optimizado */
        .expanded-content {
            transition: opacity 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateZ(0);
        }

        /* Cuando un card está expandido */
        .project-card.expanded {
            /* Forzar composición por capas */
            isolation: isolate;
            z-index: 10;
        }

        .project-card.expanded .expanded-content {
            opacity: 1;
            pointer-events: auto;
        }

        .project-card.expanded .normal-content {
            opacity: 0;
            transform: translateY(20px) translateZ(0);
            pointer-events: none;
        }

        /* Animaciones para el contenido normal - optimizadas */
        .normal-content {
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translateZ(0);
        }

        /* Estados específicos para evitar conflictos */
        .project-card:not(.expanded) {
            flex: 1 1 0%;
            opacity: 1;
        }

        .project-card.expanded {
            flex: 8 1 0%;
            opacity: 1;
        }

        .project-card.compact {
            flex: 0.3 1 0%;
            opacity: 0.7;
        }

        /* Mejorar renderizado de imágenes de fondo */
        .project-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: inherit;
            transform: translateZ(0);
            backface-visibility: hidden;
            transition: opacity 0.8s ease-in-out;
            opacity: 0;
        }

        .project-card.image-loaded::before {
            opacity: 1;
        }

        /* Estilos para el preloader */
        .image-preloader {
            opacity: 1;
            transition: opacity 0.5s ease-in-out;
        }

        .project-card.image-loaded .image-preloader {
            opacity: 0;
            pointer-events: none;
        }

        .loading-spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
        }

        /* Fade-in animation para cuando se carga la imagen */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .project-card.image-loaded .normal-content {
            animation: fadeInUp 0.6s ease-out;
        }
    </style>

    <script>
        // Función para cargar imágenes con transición suave
        function loadBackgroundImages() {
            document.querySelectorAll('.project-card').forEach(card => {
                const bgImage = card.getAttribute('data-bg-image');

                if (bgImage) {
                    // Marcar como cargando
                    card.classList.add('image-loading');

                    // Preload la imagen
                    const img = new Image();
                    img.src = bgImage;

                    img.onload = function() {
                        // Usar requestAnimationFrame para sincronizar con el renderizado
                        requestAnimationFrame(() => {
                            // Aplicar la imagen de fondo con CSS variable para mejor rendimiento
                            card.style.setProperty('--bg-image', `url('${bgImage}')`);

                            // Remover clase de loading y agregar loaded
                            card.classList.remove('image-loading');
                            card.classList.add('image-loaded');

                            // Ocultar preloader después de un pequeño delay
                            setTimeout(() => {
                                const preloader = card.querySelector('.image-preloader');
                                if (preloader) {
                                    preloader.style.opacity = '0';
                                }
                            }, 300);
                        });
                    };

                    img.onerror = function() {
                        // En caso de error, mostrar un fondo de respaldo
                        card.classList.remove('image-loading');
                        card.style.backgroundColor = '#4a5568'; // Color de respaldo
                        const preloader = card.querySelector('.image-preloader');
                        if (preloader) {
                            preloader.style.opacity = '0';
                        }
                    };
                }
            });
        }

        // Iniciar carga de imágenes cuando el DOM esté listo
        document.addEventListener('DOMContentLoaded', function() {
            loadBackgroundImages();

            // Configurar el efecto de expansión al hover
            setupCardExpansion();
        });

        // Configurar el efecto de expansión al hover
        function setupCardExpansion() {
            document.querySelectorAll('.project-card').forEach(card => {
                let expandTimeout;
                let collapseTimeout;

                card.addEventListener('mouseenter', () => {
                    // Solo permitir expansión si la imagen ya está cargada
                    if (!card.classList.contains('image-loaded')) return;

                    // Limpiar timeouts anteriores
                    clearTimeout(collapseTimeout);
                    clearTimeout(expandTimeout);

                    // Esperar un poco antes de expandir
                    expandTimeout = setTimeout(() => {
                        const hasExpanded = document.querySelector('.project-card.expanded');
                        if (!hasExpanded && !card.classList.contains('expanded')) {
                            expandCard(card);
                        }
                    }, 300);
                });

                card.addEventListener('mouseleave', () => {
                    clearTimeout(expandTimeout);

                    if (card.classList.contains('expanded')) {
                        collapseTimeout = setTimeout(() => {
                            if (!card.matches(':hover')) {
                                collapseAllCards();
                            }
                        }, 500);
                    }
                });
            });
        }

        // Función para expandir un card
        function expandCard(card) {
            // Primero preparar todos los cards
            document.querySelectorAll('.project-card').forEach(c => {
                c.classList.remove('expanded', 'compact');
                if (c !== card) {
                    c.classList.add('compact');
                }
            });

            // Usar requestAnimationFrame para sincronizar con el navegador
            requestAnimationFrame(() => {
                card.classList.add('expanded');
                card.classList.remove('compact');

                // Iniciar carrusel si existe
                initCarousel(card);
            });
        }

        // Función para contraer todos los cards
        function collapseAllCards() {
            // Usar requestAnimationFrame para mejor rendimiento
            requestAnimationFrame(() => {
                document.querySelectorAll('.project-card').forEach(c => {
                    c.classList.remove('expanded', 'compact');
                });
            });
        }

        // Resto del código del carrusel permanece igual...
        function initCarousel(card) {
            const carousel = card.querySelector('.carousel');
            if (!carousel) return;

            const items = carousel.querySelectorAll('.carousel-item');
            const indicators = card.querySelectorAll('.carousel-indicator');
            let currentIndex = 0;

            function showSlide(index) {
                items.forEach((item, i) => {
                    item.classList.toggle('hidden', i !== index);
                    item.classList.toggle('block', i === index);
                });

                indicators.forEach((indicator, i) => {
                    indicator.classList.toggle('bg-white', i === index);
                    indicator.classList.toggle('bg-white/50', i !== index);
                });

                currentIndex = index;
            }

            indicators.forEach((indicator, index) => {
                indicator.addEventListener('click', () => {
                    showSlide(index);
                });
            });

            let autoSlide = setInterval(() => {
                let nextIndex = (currentIndex + 1) % items.length;
                showSlide(nextIndex);
            }, 5000);

            carousel.addEventListener('mouseenter', () => {
                clearInterval(autoSlide);
            });

            carousel.addEventListener('mouseleave', () => {
                autoSlide = setInterval(() => {
                    let nextIndex = (currentIndex + 1) % items.length;
                    showSlide(nextIndex);
                }, 5000);
            });
        }

        console.log('Portfolio with smooth image loading initialized');
    </script>
@endsection
