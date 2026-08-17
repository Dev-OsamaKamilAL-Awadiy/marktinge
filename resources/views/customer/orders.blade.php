@extends('layouts.app')

@section('title', __('customer.title_orders'))

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('customer.order_history') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('customer.order_history_desc') }}</p>
    </div>

    <div class="space-y-4 pb-8">
        @forelse($orders as $order)
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <p class="font-bold text-gray-900">{{ $order->order_number }}</p>
                        <p class="text-xs text-gray-400">{{ $order->created_at->format('M d, Y H:i') }}</p>
                    </div>
                    @php
                        $badge = match($order->status) {
                            'requested' => 'bg-amber-50 text-amber-700',
                            'confirmed' => 'bg-blue-50 text-blue-700',
                            'preparing' => 'bg-purple-50 text-purple-700',
                            'delivered' => 'bg-green-50 text-green-700',
                            default => 'bg-red-50 text-red-700',
                        };
                        $progress = match($order->status) {
                            'requested' => 20, 'confirmed' => 40, 'preparing' => 70, 'delivered' => 100, default => 10,
                        };
                    @endphp
                    <span class="text-xs rounded-full px-2.5 py-1 capitalize {{ $badge }}">{{ __($order->status) }}</span>
                </div>

                <div class="mt-4 flex items-center gap-2">
                    <div class="h-2 flex-1 rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full bg-brand-600 rounded-full" style="width: {{ $progress }}%"></div>
                    </div>
                    <span class="text-xs text-gray-400">{{ $progress }}%</span>
                </div>

                <div class="mt-4 grid md:grid-cols-3 gap-4 text-sm">
                    <div class="rounded-lg bg-gray-50 p-3">
                        <p class="text-xs text-gray-400 mb-1">💊 {{ __('customer.medication') }}</p>
                        <p class="font-semibold text-gray-900">{{ $order->product->name }}</p>
                        <p class="text-xs text-gray-500">{{ __('customer.qty_label') }}: {{ $order->quantity }} &middot; ${{ number_format($order->product->price * $order->quantity, 2) }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-3">
                        <p class="text-xs text-gray-400 mb-1">📋 {{ __('customer.usage_instructions') }}</p>
                        <p class="text-gray-700">{{ $order->usage_instructions ?? __('customer.follow_pharmacist') }}</p>
                    </div>
                    <div class="rounded-lg bg-gray-50 p-3">
                        <p class="text-xs text-gray-400 mb-1">🏪 {{ __('customer.pharmacy_label') }}</p>
                        <a href="{{ route('pharmacies.show', $order->pharmacy) }}" class="font-semibold text-brand-600 hover:underline">{{ $order->pharmacy->pharmacy_name }}</a>
                        <p class="text-xs text-gray-500">{{ $order->pharmacy->address ?? __('customer.location_not_set') }}</p>
                        <p class="text-xs text-gray-500">📞 {{ $order->pharmacy->contact_numbers ?? __('common.none') }}</p>
                    </div>
                </div>

                @if($order->notes)
                    <p class="mt-3 text-xs text-gray-500">📝 {{ __('common.notes') }}: {{ $order->notes }}</p>
                @endif

                @if($order->status === 'delivered')
                    <div class="mt-3">
                        <a href="{{ route('pharmacies.show', $order->pharmacy) }}#reviews" class="text-xs text-brand-600 font-semibold hover:underline">⭐ {{ __('customer.rate_pharmacy') }}</a>
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">📦</p>
                <p>{{ __('customer.no_orders_empty') }}</p>
                <a href="{{ route('search', ['q' => '']) }}" class="inline-block mt-3 text-brand-600 font-semibold hover:underline">{{ __('customer.search_medicines') }} →</a>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $orders->links() }}</div>
@endsection
