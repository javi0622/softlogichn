@extends('layouts.app')

@section('content')
    <section class="py-20 max-w-6xl mx-auto px-4">

        <div class="text-center mb-16">
            <x-section-title :title="__('messages.about_us')" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-1 gap-12 items-center mb-16">
            <div class="text-justify">
                <p class="text-lg text-gray-600 leading-relaxed">
                    {{ __('messages.about_text') }}
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
            <div
                class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-[#247293] rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 10V3L4 14h7v7l9-11h-7z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-[#247293] mb-4">{{ __('messages.mission') }}</h3>
                <p class="text-gray-600 leading-relaxed">
                    {{ __('messages.mission_text') }}
                </p>
            </div>

            <div
                class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-[#247293] rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-[#247293] mb-4">{{ __('messages.vision') }}</h3>
                <p class="text-gray-600 leading-relaxed">
                    {{ __('messages.vision_text') }}
                </p>
            </div>


            <div
                class="bg-white p-8 rounded-2xl shadow-lg border border-gray-100 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-[#247293] rounded-full flex items-center justify-center mx-auto mb-6">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                        </path>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-[#247293] mb-4">{{ __('messages.values') }}</h3>
                <p class="text-gray-600 leading-relaxed">
                    {{ __('messages.values_text') }}
                </p>
            </div>
        </div>

    </section>
@endsection
