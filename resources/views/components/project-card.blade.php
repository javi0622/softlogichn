@props([
    'title' => '',
    'shortDescription' => '',
    'fullDescription' => '',
    'category' => '',
    'categoryIcon' => '',
    'technologies' => [],
    'primaryButton' => null,
    'secondaryButton' => null,
    'carouselImages' => [],
])

<!-- Fondo con gradiente -->
<div class="absolute inset-0 bg-linear-to-t from-black/80 via-black/40 to-transparent"></div>

<!-- Contenido normal (se oculta al expandir) -->
<div class="normal-content absolute bottom-0 left-0 right-0 p-8 text-white z-10 transition-all duration-500 ease-in-out">
    <div class="flex items-center gap-3 mb-4">
        <div class="bg-[#247293]/40 backdrop-blur-sm p-2 rounded-xl">
            {!! $categoryIcon !!}
        </div>
        <span class="text-sm font-semibold bg-white/20 backdrop-blur-sm px-3 py-1.5 rounded-full">
            {{ $category }}
        </span>
    </div>
    <h3 class="text-3xl font-bold mb-4">{{ $title }}</h3>
    <p class="text-lg text-gray-200 max-w-2xl leading-relaxed">
        {{ $shortDescription }}
    </p>
    <div class="flex items-center justify-between mt-8">
        <div class="flex gap-2 flex-wrap">
            @foreach (array_slice($technologies, 0, 3) as $tech)
                <span
                    class="bg-white/20 backdrop-blur-sm text-white text-sm px-3 py-1.5 rounded-full border border-white/30">
                    {{ $tech }}
                </span>
            @endforeach
            @if (count($technologies) > 3)
                <span
                    class="bg-white/20 backdrop-blur-sm text-white text-sm px-3 py-1.5 rounded-full border border-white/30">
                    +{{ count($technologies) - 3 }}
                </span>
            @endif
        </div>
    </div>
</div>

<!-- Contenido expandido -->
<div
    class="expanded-content absolute inset-0 bg-black/70 backdrop-blur-sm z-20 p-8 opacity-0 pointer-events-none transition-all duration-500 overflow-y-auto">
    <div class="max-w-full mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16">
            <!-- Carrusel de imágenes -->
            <div class="relative m-h-11/12 h-11/12 ">
                <div
                    class="rounded-3xl overflow-hidden shadow-2xl bg-gray-200 h-96 lg:h-[600px] flex items-center justify-center">
                    @if (count($carouselImages) > 0)
                        <div class="carousel w-full h-full">
                            @foreach ($carouselImages as $index => $image)
                                <div class="carousel-item w-full h-full {{ $index === 0 ? 'block' : 'hidden' }}">
                                    <img src="{{ $image }}"
                                        alt="{{ $title }} - Imagen {{ $index + 1 }}"
                                        class="w-full h-full object-contain">
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-gray-500">Carrusel</p>
                    @endif
                </div>

                <!-- CONTROLES DEL CARRUSEL - FUERA del div principal pero dentro del relative -->
                @if (count($carouselImages) > 1)
                    <div style="margin-bottom:-10%"
                        class="absolute bottom-0 left-1/2 transform -translate-x-1/2 flex gap-2 z-30">
                        @foreach ($carouselImages as $index => $image)
                            <button
                                class="carousel-indicator w-3 h-3 rounded-full bg-gray-500/40 hover:bg-white transition-colors {{ $index === 0 ? 'bg-white' : '' }}"
                                data-slide-to="{{ $index }}"></button>
                        @endforeach
                    </div>
                @endif

            </div>



            <!-- Información del proyecto -->
            <div class="py-4 lg:py-8 text-white">
                <div class="flex items-center gap-4 mb-6">
                    <div class="bg-[#4cc9ef]/30 p-3 rounded-2xl">
                        {!! $categoryIcon !!}
                    </div>
                    <span class="text-white font-semibold bg-[#4cc9ef]/30 px-4 py-2 rounded-full text-lg">
                        {{ $category }}
                    </span>
                </div>
                <h2 class="text-4xl lg:text-5xl font-bold mb-6 leading-tight">{{ $title }}</h2>
                <p class="text-xl text-gray-300 mb-10 leading-relaxed">
                    {{ $fullDescription }}
                </p>
                <div class="mb-10">
                    <h3 class="text-2xl font-semibold mb-6">{{ __('messages.used_teconologies') }}</h3>
                    <div class="flex flex-wrap gap-4">
                        @foreach ($technologies as $tech)
                            <span
                                class="bg-linear-to-r from-[#4cc9ef]/30 to-[#247293]/30  text-white px-5 py-3 rounded-2xl font-semibold shadow-lg">
                                {{ $tech }}
                            </span>
                        @endforeach
                    </div>
                </div>
                <div class="flex flex-wrap gap-6">
                    @if ($primaryButton)
                        <a target="_blank"
                            class="border-2 border-gray-300 hover:border-[#247293] text-gray-300 hover:text-blue-300 px-8 py-4 rounded-2xl font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 flex items-center gap-3 text-lg">
                            {{ $primaryButton['text'] }}
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14">
                                </path>
                            </svg>
                        </a>
                    @endif
                    @if ($secondaryButton)
                        <a target="_blank"
                            class="border-2 border-gray-300 hover:border-[#247293] text-gray-300 hover:text-blue-300 px-8 py-4 rounded-2xl font-bold shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-2 flex items-center gap-3 text-lg">
                            {{ $secondaryButton['text'] }}
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
                            </svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
