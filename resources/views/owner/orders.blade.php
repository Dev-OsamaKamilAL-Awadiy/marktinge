@extends('layouts.app')

@section('title', __('owner.title_orders'))

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('owner.orders_my_pharmacy') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('owner.orders_my_pharmacy_desc') }}</p>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                    <th class="px-4 py-3">{{ __('owner.table_order') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_customer') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_product') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_qty') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_notes') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_date') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_status') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('owner.table_update') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-4 py-3">
                            <p class="font-medium">{{ $order->customer->name }}</p>
                            <p class="text-xs text-gray-400">{{ $order->customer->phone }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <p>{{ $order->product->name }}</p>
                            @if($order->usage_instructions)
                                <p class="text-xs text-gray-400">💡 {{ $order->usage_instructions }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3">{{ $order->quantity }}</td>
                        <td class="px-4 py-3 text-xs text-gray-400 max-w-[140px] truncate">{{ $order->notes ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-400">{{ $order->created_at->format('M d, H:i') }}</td>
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
                            <span class="text-xs rounded-full px-2.5 py-1 capitalize {{ $badge }}">{{ __('common.'.$order->status) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('owner.orders.status', $order) }}" class="flex justify-end items-center gap-1">
                                @csrf
                                <select name="status" class="rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:ring-2 focus:ring-brand-500 outline-none">
                                    @foreach(['requested', 'confirmed', 'preparing', 'delivered', 'cancelled'] as $s)
                                        <option value="{{ $s }}" @selected($order->status === $s)>{{ __('common.'.$s) }}</option>
                                    @endforeach
                                </select>
                                <button class="text-brand-600 hover:underline text-xs font-semibold">{{ __('common.save') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-16 text-center text-gray-400">
                        <p class="text-4xl mb-3">📦</p>
                        <p>{{ __('owner.no_orders_owner') }}</p>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $orders->links() }}</div>
@endsection
