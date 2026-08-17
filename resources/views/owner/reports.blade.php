@extends('layouts.app')

@section('title', __('owner.title_reports'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('owner.monthly_reports') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('owner.reports_desc') }}</p>
        </div>
        <form method="GET" action="{{ route('owner.reports') }}" class="flex gap-2 items-center">
            <input type="month" name="month" value="{{ $month }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            <button class="bg-gray-900 text-white rounded-lg px-4 py-2 text-sm font-semibold">{{ __('common.view') }}</button>
        </form>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="{{ __('common.orders') }}" value="{{ $totalOrders }}" icon="📦" color="bg-cyan-50 text-cyan-600" />
        <x-stat-card label="{{ __('owner.units_sold_stat') }}" value="{{ $unitsSold }}" icon="💊" color="bg-brand-50 text-brand-600" />
        <x-stat-card label="{{ __('owner.revenue') }}" value="${{ number_format($revenue, 2) }}" icon="💰" color="bg-emerald-50 text-emerald-600" />
        <x-stat-card label="{{ __('owner.visitors_stat') }}" value="{{ $visitors }}" icon="👁️" color="bg-indigo-50 text-indigo-600" />
        <x-stat-card label="{{ __('owner.complaints_stat') }}" value="{{ $complaintsCount }}" icon="⚠️" color="bg-red-50 text-red-600" />
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto">
        <h3 class="font-bold text-gray-900 px-5 pt-4 pb-3">{{ __('owner.orders_in_month', ['month' => $month]) }}</h3>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                    <th class="px-4 py-3">{{ __('owner.table_order') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_customer') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_product') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_qty') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_status') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_date') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ordersList as $order)
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-4 py-3">{{ $order->customer->name }}</td>
                        <td class="px-4 py-3">{{ $order->product->name }}</td>
                        <td class="px-4 py-3">{{ $order->quantity }}</td>
                        <td class="px-4 py-3 capitalize text-gray-600">{{ __('common.'.$order->status) }}</td>
                        <td class="px-4 py-3 text-gray-400">{{ $order->created_at->format('M d, Y') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400">{{ __('owner.no_orders_this_month') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
