<nav class="bg-white shadow-md sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 py-3 flex justify-between items-center">
        <img src="{{ asset('images/SoftLogicLogo (1).png') }}" alt="Logo" class="h-15 w-auto">
        <div class="flex items-center space-x-4">
            <div class="hidden md:flex space-x-6">
                <a href="{{ url('/') }}" class="hover:text-primary">{{ __('messages.home') }}</a>
                <a href="{{ url('/servicios') }}" class="hover:text-primary">{{ __('messages.services') }}</a>
                <a href="{{ url('/portafolio') }}" class="hover:text-primary">{{ __('messages.portfolio') }}</a>
                <a href="{{ url('/nosotros') }}" class="hover:text-primary">{{ __('messages.about') }}</a>
            </div>

            <a href="{{ url('/contacto') }}" class="btn-primary">{{ __('messages.contact') }}</a>

            <div class="ml-4">
                <a href="{{ route('lang.switch', 'es') }}" data-switch-locale class="text-sm">ES</a> |
                <a href="{{ route('lang.switch', 'en') }}" data-switch-locale class="text-sm">EN</a>
            </div>
        </div>
    </div>
</nav>
