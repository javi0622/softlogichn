        <!-- Nav vertical fijo -->
        <div class="fixed right-8 top-1/2 transform -translate-y-1/2 z-50 flex flex-col gap-4">
            <!-- Botón Análisis -->
            <button data-nav-item="0"
                class="nav-dot group relative flex items-center justify-center w-12 h-12 rounded-full bg-white shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300">
                <div class="w-3 h-3 bg-gray-400 rounded-full group-hover:bg-[#247293] transition-colors duration-300">
                </div>
                <div class="absolute right-full mr-3 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    <span class="bg-[#247293] text-white text-sm font-medium px-3 py-1 rounded-lg whitespace-nowrap">
                        {{ __('messages.analysis') }}
                    </span>
                </div>
            </button>

            <!-- Botón Software Personalizado -->
            <button data-nav-item="1"
                class="nav-dot group relative flex items-center justify-center w-12 h-12 rounded-full bg-white shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300">
                <div class="w-3 h-3 bg-gray-400 rounded-full group-hover:bg-[#247293] transition-colors duration-300">
                </div>
                <div class="absolute right-full mr-3 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    <span class="bg-[#247293] text-white text-sm font-medium px-3 py-1 rounded-lg whitespace-nowrap">
                        {{ __('messages.custom_software') }}
                    </span>
                    </span>
            </button>

            <!-- Botón Integración -->
            <button data-nav-item="2"
                class="nav-dot group relative flex items-center justify-center w-12 h-12 rounded-full bg-white shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300">
                <div class="w-3 h-3 bg-gray-400 rounded-full group-hover:bg-[#247293] transition-colors duration-300">
                </div>
                <div class="absolute right-full mr-3 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    <span class="bg-[#247293] text-white text-sm font-medium px-3 py-1 rounded-lg whitespace-nowrap">
                        {{ __('messages.integration') }}
                    </span>
                </div>
            </button>

            <!-- Botón Apps Móviles -->
            <button data-nav-item="3"
                class="nav-dot group relative flex items-center justify-center w-12 h-12 rounded-full bg-white shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300">
                <div class="w-3 h-3 bg-gray-400 rounded-full group-hover:bg-[#247293] transition-colors duration-300">
                </div>
                <div class="absolute right-full mr-3 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    <span class="bg-[#247293] text-white text-sm font-medium px-3 py-1 rounded-lg whitespace-nowrap">
                        {{ __('messages.development_movile') }}
                    </span>
                </div>
            </button>

            <!-- Botón Diseño Web -->
            <button data-nav-item="4"
                class="nav-dot group relative flex items-center justify-center w-12 h-12 rounded-full bg-white shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300">
                <div class="w-3 h-3 bg-gray-400 rounded-full group-hover:bg-[#247293] transition-colors duration-300">
                </div>
                <div class="absolute right-full mr-3 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    <span class="bg-[#247293] text-white text-sm font-medium px-3 py-1 rounded-lg whitespace-nowrap">
                        {{ __('messages.web_design') }}
                    </span>
                </div>
            </button>

            <!-- Botón Outsourcing -->
            <button data-nav-item="5"
                class="nav-dot group relative flex items-center justify-center w-12 h-12 rounded-full bg-white shadow-lg border border-gray-200 hover:shadow-xl transition-all duration-300">
                <div class="w-3 h-3 bg-gray-400 rounded-full group-hover:bg-[#247293] transition-colors duration-300">
                </div>
                <div class="absolute right-full mr-3 opacity-0 group-hover:opacity-100 transition-all duration-300">
                    <span class="bg-[#247293] text-white text-sm font-medium px-3 py-1 rounded-lg whitespace-nowrap">
                        {{ __('messages.it_outsourcing') }}
                    </span>
                </div>
            </button>
        </div>
