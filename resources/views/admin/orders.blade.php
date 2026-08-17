@extends('layouts.app')

@section('title', __('admin.title_orders'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.all_orders') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('admin.all_orders_desc') }}</p>
        </div>
        <form method="GET" action="{{ route('admin.orders') }}" class="flex gap-2">
            <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                <option value="">{{ __('common.all_statuses') }}</option>
                @foreach(['requested', 'confirmed', 'preparing', 'delivered', 'cancelled'] as $s)
                    <option value="{{ $s }}" @selected(request('status') === $s)>{{ __('common.' . $s) }}</option>
                @endforeach
            </select>
            <button class="bg-gray-900 text-white rounded-lg px-4 py-2 text-sm font-semibold">{{ __('common.filter') }}</button>
        </form>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                    <th class="px-4 py-3">{{ __('common.order') }}</th>
                    <th class="px-4 py-3">{{ __('common.customers') }}</th>
                    <th class="px-4 py-3">{{ __('common.product') }}</th>
                    <th class="px-4 py-3">{{ __('admin.table_pharmacy') }}</th>
                    <th class="px-4 py-3">Qty</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">{{ __('admin.table_status') }}</th>
                    <th class="px-4 py-3 text-right">Update</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $order->customer->name }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $order->product->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $order->pharmacy->pharmacy_name }}</td>
                        <td class="px-4 py-3">{{ $order->quantity }}</td>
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
                            <span class="text-xs rounded-full px-2.5 py-1 capitalize {{ $badge }}">{{ __('common.' . $order->status) }}</span>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="flex justify-end items-center gap-1">
                                @csrf
                                <select name="status" class="rounded-lg border border-gray-300 px-2 py-1.5 text-xs focus:ring-2 focus:ring-brand-500 outline-none">
                                    @foreach(['requested', 'confirmed', 'preparing', 'delivered', 'cancelled'] as $s)
                                        <option value="{{ $s }}" @selected($order->status === $s)>{{ __('common.' . $s) }}</option>
                                    @endforeach
                                </select>
                                <button class="text-brand-600 hover:underline text-xs font-semibold">{{ __('common.save') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-10 text-center text-gray-400">{{ __('admin.no_orders_found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $orders->links() }}</div>
@endsection
