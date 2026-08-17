@extends('layouts.app')

@section('title', __('pharmacies.title_index'))

@section('content')
    <div class="py-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('pharmacies.all_pharmacies') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('pharmacies.all_pharmacies_desc') }}</p>
    </div>

    @if($pharmacies->isEmpty())
        <div class="text-center py-16 text-gray-400">
            <p class="text-4xl mb-3">🏪</p>
            <p>{{ __('pharmacies.no_pharmacies') }}</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pb-8">
            @foreach($pharmacies as $pharmacy)
                <a href="{{ route('pharmacies.show', $pharmacy) }}" class="bg-white border border-gray-200 rounded-xl p-5 hover:shadow-md transition">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center text-xl font-bold">{{ substr($pharmacy->pharmacy_name, 0, 1) }}</div>
                        <div>
                            <h3 class="font-semibold text-gray-900">{{ $pharmacy->pharmacy_name }}</h3>
                            <p class="text-xs text-gray-400">{{ $pharmacy->address ?? __('common.none') }}</p>
                        </div>
                    </div>
                    <div class="mt-3 flex items-center gap-4 text-xs text-gray-500">
                        <span>💊 {{ $pharmacy->products_count }} {{ __('common.products') }}</span>
                        @php($avg = $pharmacy->averageRating())
                        <span>
                            <span class="text-amber-500">★</span>
                            {{ $avg > 0 ? $avg : __('pharmacies.no_ratings') }}
                        </span>
                    </div>
                </a>
            @endforeach
        </div>
    @endif
@endsection
