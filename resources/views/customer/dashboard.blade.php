@extends('layouts.app')

@section('title', __('customer.title_dashboard'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('customer.welcome') }}, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('customer.customer_dashboard_desc') }}</p>
        </div>
        <a href="{{ route('pharmacies.index') }}" class="bg-brand-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-brand-700 w-fit">{{ __('customer.browse_pharmacies') }}</a>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="{{ __('customer.total_orders') }}" value="{{ $stats['orders'] }}" icon="📦" color="bg-cyan-50 text-cyan-600" />
        <x-stat-card label="{{ __('customer.delivered') }}" value="{{ $stats['delivered'] }}" icon="✅" color="bg-green-50 text-green-600" />
        <x-stat-card label="{{ __('customer.pending') }}" value="{{ $stats['pending'] }}" icon="⏳" color="bg-amber-50 text-amber-600" />
        <x-stat-card label="{{ __('customer.my_reviews') }}" value="{{ $stats['reviews'] }}" icon="⭐" color="bg-purple-50 text-purple-600" />
    </div>

    <div class="grid lg:grid-cols-3 gap-6 mb-6">
        <div class="lg:col-span-2 bg-white border border-gray-200 rounded-xl overflow-x-auto">
            <div class="flex items-center justify-between px-5 pt-4 pb-3">
                <h3 class="font-bold text-gray-900">{{ __('customer.recent_activity') }}</h3>
                <a href="{{ route('customer.orders') }}" class="text-xs text-brand-600 font-semibold hover:underline">{{ __('common.view') }} →</a>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                        <th class="px-4 py-3">{{ __('common.order') }}</th>
                        <th class="px-4 py-3">{{ __('common.product') }}</th>
                        <th class="px-4 py-3">{{ __('common.pharmacy') }}</th>
                        <th class="px-4 py-3">{{ __('common.status') }}</th>
                        <th class="px-4 py-3">{{ __('common.date') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr class="border-b border-gray-100">
                            <td class="px-4 py-3 font-semibold text-gray-900">{{ $order->order_number }}</td>
                            <td class="px-4 py-3">{{ $order->product->name }}</td>
                            <td class="px-4 py-3">
                                <a href="{{ route('pharmacies.show', $order->pharmacy) }}" class="text-brand-600 hover:underline">{{ $order->pharmacy->pharmacy_name }}</a>
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $badge = match($order->status) {
                                        'requested' => 'bg-amber-50 text-amber-700',
                                        'confirmed' => 'bg-blue-50 text-blue-700',
                                        'preparing' => 'bg-purple-50 text-purple-700',
                                        'delivered' => 'bg-green-50 text-green-700',
                                        default => 'bg-red-50 text-red-700',
                                    };
                                @endphp
                                <span class="text-xs rounded-full px-2.5 py-1 capitalize {{ $badge }}">{{ __($order->status) }}</span>
                            </td>
                            <td class="px-4 py-3 text-gray-400">{{ $order->created_at->format('M d') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-gray-400">{{ __('customer.no_orders_yet') }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="space-y-6">
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <h3 class="font-bold text-gray-900 mb-3">🕐 {{ __('customer.recent_searches') }}</h3>
                @forelse($recentSearches as $search)
                    <div class="flex items-center justify-between py-1.5 text-sm">
                        <span class="text-gray-700">🔍 {{ $search->term }}</span>
                        <span class="text-xs text-gray-400">{{ $search->created_at->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="text-sm text-gray-400">{{ __('customer.no_recent_searches') }}</p>
                @endforelse
            </div>

            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <h3 class="font-bold text-gray-900 mb-3">🏪 {{ __('customer.pharmacies_dealt_with') }}</h3>
                @forelse($recentPharmacies as $pharmacy)
                    <a href="{{ route('pharmacies.show', $pharmacy) }}" class="block py-1.5 text-sm text-brand-600 hover:underline">{{ $pharmacy->pharmacy_name }}</a>
                @empty
                    <p class="text-sm text-gray-400">{{ __('customer.no_pharmacies_dealt') }}</p>
                @endforelse
            </div>
        </div>
    </div>

    <h2 class="text-lg font-bold text-gray-900 mb-3">{{ __('customer.available_medicines') }}</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 pb-8">
        @forelse($availableProducts as $product)
            <a href="{{ route('pharmacies.show', $product->owner) }}" class="bg-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition">
                <div class="h-24 rounded-lg bg-gray-100 flex items-center justify-center text-3xl mb-3">💊</div>
                <h3 class="font-semibold text-gray-900 text-sm">{{ $product->name }}</h3>
                <p class="text-xs text-gray-400 mt-0.5">{{ $product->owner->pharmacy_name }}</p>
                <div class="mt-2 flex items-center justify-between">
                    <span class="font-bold text-brand-700">${{ number_format($product->price, 2) }}</span>
                    <span class="text-xs text-gray-400">{{ $product->quantity }} {{ __('common.units_in_stock') }}</span>
                </div>
            </a>
        @empty
            <p class="text-gray-400 text-sm col-span-full">{{ __('customer.no_medicines') }}</p>
        @endforelse
    </div>
@endsection
