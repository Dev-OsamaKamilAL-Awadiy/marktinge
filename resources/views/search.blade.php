@extends('layouts.app')

@section('title', __('search.title'))

@section('content')
    <div class="py-6 pb-10">
        <form action="{{ route('search') }}" method="GET" class="max-w-2xl">
            <div class="flex rounded-xl overflow-hidden shadow-sm border border-gray-200 bg-white">
                <input type="text" name="q" value="{{ $query }}" placeholder="{{ __('search.search_placeholder') }}"
                       class="flex-1 px-5 py-3 text-sm focus:outline-none">
                <button class="bg-brand-600 text-white px-6 text-sm font-semibold hover:bg-brand-700">{{ __('common.search') }}</button>
            </div>
        </form>

        <div class="mt-6">
            <h1 class="text-lg font-bold text-gray-900">{{ __('search.results_for') }} "{{ $query }}"</h1>
            <p class="text-sm text-gray-400 mt-1">{{ $resultCount }} {{ __('search.matches_found') }}</p>
        </div>

        @if($products->isNotEmpty())
            <h2 class="mt-8 font-bold text-gray-900 text-lg mb-3">{{ __('search.medicines') }} ({{ $products->count() }})</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($products as $product)
                    <div class="bg-white border border-gray-200 rounded-xl p-4 flex flex-col">
                        <div class="h-24 rounded-lg bg-gray-100 flex items-center justify-center text-3xl mb-3">💊</div>
                        <h3 class="font-semibold text-gray-900 text-sm">{{ $product->name }}</h3>
                        <p class="text-xs text-gray-400 mt-0.5">
                            <a href="{{ route('pharmacies.show', $product->owner) }}" class="text-brand-600 hover:underline">{{ $product->owner->pharmacy_name }}</a>
                        </p>
                        <div class="mt-2 flex items-center justify-between">
                            <span class="font-bold text-brand-700">${{ number_format($product->price, 2) }}</span>
                            <span class="text-xs text-gray-400">{{ $product->quantity }} {{ __('search.in_stock') }}</span>
                        </div>
                        <a href="{{ route('pharmacies.show', $product->owner) }}" class="mt-3 text-center bg-brand-50 text-brand-700 rounded-lg px-3 py-1.5 text-sm font-semibold hover:bg-brand-100">{{ __('search.view_pharmacy') }}</a>
                    </div>
                @endforeach
            </div>
        @endif

        @if($pharmacies->isNotEmpty())
            <h2 class="mt-8 font-bold text-gray-900 text-lg mb-3">{{ __('search.pharmacies') }} ({{ $pharmacies->count() }})</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($pharmacies as $pharmacy)
                    <a href="{{ route('pharmacies.show', $pharmacy) }}" class="bg-white border border-gray-200 rounded-xl p-5 hover:shadow-md transition">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center text-xl font-bold">{{ substr($pharmacy->pharmacy_name, 0, 1) }}</div>
                            <div>
                                <h3 class="font-semibold text-gray-900">{{ $pharmacy->pharmacy_name }}</h3>
                                <p class="text-xs text-gray-400">{{ $pharmacy->address ?? __('search.location_not_set') }}</p>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-gray-500">💊 {{ $pharmacy->products_count }} {{ __('common.products') }}</p>
                    </a>
                @endforeach
            </div>
        @endif

        @if($resultCount === 0)
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">🔍</p>
                <p>{{ __('search.no_results_text') }}</p>
            </div>
        @endif
    </div>
@endsection
