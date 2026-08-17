@extends('layouts.app')

@section('title', __('home.title'))

@section('content')
    <div class="text-center py-10 md:py-16">
        <div class="w-20 h-20 mx-auto rounded-2xl bg-brand-600 text-white flex items-center justify-center text-4xl mb-4 shadow-lg shadow-brand-200">✚</div>
        <h1 class="text-3xl md:text-5xl font-extrabold text-gray-900">Pharmacy Hub</h1>
        <p class="mt-3 text-gray-500 max-w-2xl mx-auto text-sm md:text-base">
            {{ __('home.hero_subtitle') }}
        </p>

        <form action="{{ route('search') }}" method="GET" class="mt-8 max-w-2xl mx-auto">
            <div class="flex rounded-xl overflow-hidden shadow-lg border border-gray-200 bg-white">
                <input type="text" name="q" placeholder="{{ __('home.search_placeholder') }}"
                       class="flex-1 px-5 py-3.5 text-sm focus:outline-none">
                <button class="bg-brand-600 text-white px-6 md:px-10 text-sm font-semibold hover:bg-brand-700">{{ __('common.search') }}</button>
            </div>
            <div class="mt-3 flex flex-wrap justify-center gap-2 text-xs text-gray-500">
                <span class="bg-gray-100 rounded-full px-3 py-1">💊 {{ __('home.search_by_medicine') }}</span>
                <span class="bg-gray-100 rounded-full px-3 py-1">🏪 {{ __('home.search_by_pharmacy') }}</span>
            </div>
        </form>

        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('register') }}" class="bg-brand-600 text-white rounded-lg px-6 py-3 text-sm font-semibold hover:bg-brand-700">{{ __('home.join_owner') }}</a>
            <a href="{{ route('register') }}" class="bg-white border border-gray-300 rounded-lg px-6 py-3 text-sm font-semibold text-gray-700 hover:border-brand-400">{{ __('home.join_customer') }}</a>
        </div>
    </div>

    <section class="mt-10">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-xl font-bold text-gray-900">{{ __('home.available_pharmacies') }}</h2>
            <a href="{{ route('pharmacies.index') }}" class="text-sm text-brand-600 font-medium hover:underline">{{ __('common.view_all_link') }}</a>
        </div>
        @if($pharmacies->isEmpty())
            <p class="text-gray-400 text-sm">{{ __('home.no_pharmacies') }}</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($pharmacies as $pharmacy)
                    <a href="{{ route('pharmacies.show', $pharmacy) }}" class="bg-white border border-gray-200 rounded-xl p-5 hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center text-xl font-bold">{{ substr($pharmacy->pharmacy_name, 0, 1) }}</div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $pharmacy->pharmacy_name }}</h3>
                                <p class="text-xs text-gray-400">{{ $pharmacy->address ?? __('common.location_not_set') }}</p>
                            </div>
                        </div>
                        <div class="mt-3 flex items-center gap-3 text-xs text-gray-500">
                            <span>💊 {{ $pharmacy->products_count }} {{ __('common.products') }}</span>
                            @if($pharmacy->receivedReviews()->count())
                                <span class="star {{ $pharmacy->averageRating() >= 1 ? 'active' : '' }}">★</span><span>{{ $pharmacy->averageRating() }}</span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>

    <section class="mt-12 pb-8">
        <h2 class="text-xl font-bold text-gray-900 mb-4">{{ __('home.recent_medicines') }}</h2>
        @if($recentProducts->isEmpty())
            <p class="text-gray-400 text-sm">{{ __('home.no_medicines') }}</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($recentProducts as $product)
                    <a href="{{ route('pharmacies.show', $product->owner) }}" class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
                        <div class="h-28 rounded-lg bg-gray-100 flex items-center justify-center text-4xl mb-3">💊</div>
                        <h3 class="font-semibold text-gray-900 text-sm">{{ $product->name }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">{{ $product->owner->pharmacy_name }}</p>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="font-bold text-brand-700">${{ number_format($product->price, 2) }}</span>
                            <span class="text-xs text-gray-400">{{ $product->quantity }} {{ __('common.in_stock') }}</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
@endsection
