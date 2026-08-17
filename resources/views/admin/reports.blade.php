@extends('layouts.app')

@section('title', __('admin.title_reports'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.monthly_reports') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('admin.platform_report') }}</p>
        </div>
        <form method="GET" action="{{ route('admin.reports') }}" class="flex gap-2 items-center">
            <input type="month" name="month" value="{{ $month }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            <button class="bg-gray-900 text-white rounded-lg px-4 py-2 text-sm font-semibold">{{ __('common.view') }}</button>
        </form>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
        <x-stat-card label="{{ __('admin.orders_stat') }}" value="{{ $totalOrders }}" icon="📦" color="bg-cyan-50 text-cyan-600" />
        <x-stat-card label="{{ __('common.delivered') }}" value="{{ $delivered }}" icon="✅" color="bg-green-50 text-green-600" />
        <x-stat-card label="{{ __('admin.revenue_est') }}" value="${{ number_format($revenue, 2) }}" icon="💰" color="bg-emerald-50 text-emerald-600" />
        <x-stat-card label="{{ __('admin.platform_visits') }}" value="{{ $visits }}" icon="👁️" color="bg-indigo-50 text-indigo-600" />
        <x-stat-card label="{{ __('admin.new_users') }}" value="{{ $newUsers }}" icon="👥" color="bg-purple-50 text-purple-600" />
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto">
        <h3 class="font-bold text-gray-900 px-5 pt-4 pb-3">{{ __('admin.orders_by_pharmacy') }}</h3>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                    <th class="px-4 py-3">{{ __('admin.table_pharmacy_col') }}</th>
                    <th class="px-4 py-3">{{ __('admin.table_orders_col') }}</th>
                    <th class="px-4 py-3">{{ __('admin.units_sold') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($byPharmacy as $row)
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $row->pharmacy->pharmacy_name }}</td>
                        <td class="px-4 py-3">{{ $row->orders_count }}</td>
                        <td class="px-4 py-3">{{ $row->units_sold }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3" class="px-4 py-10 text-center text-gray-400">{{ __('admin.no_order_data_month') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
