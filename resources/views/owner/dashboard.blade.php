@extends('layouts.app')

@section('title', __('owner.title_dashboard'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Welcome, {{ auth()->user()->name }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ auth()->user()->pharmacy_name }} — {{ __('owner.owner_dashboard_desc') }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('owner.products.create') }}" class="bg-brand-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-brand-700">+ {{ __('owner.add_product') }}</a>
            <a href="{{ route('pharmacies.show', auth()->user()) }}" target="_blank" class="bg-white border border-gray-300 rounded-lg px-4 py-2 text-sm font-semibold text-gray-700 hover:border-brand-400">{{ __('owner.view_my_page') }} ↗</a>
        </div>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="{{ __('owner.total_products') }}" value="{{ $products }}" icon="💊" color="bg-brand-50 text-brand-600" />
        <x-stat-card label="{{ __('owner.in_stock') }}" value="{{ $inStock }}" icon="✅" color="bg-green-50 text-green-600" />
        <x-stat-card label="{{ __('owner.total_orders') }}" value="{{ $orders }}" icon="📦" color="bg-cyan-50 text-cyan-600" />
        <x-stat-card label="{{ __('owner.pending_orders') }}" value="{{ $pendingOrders }}" icon="⏳" color="bg-amber-50 text-amber-600" />
        <x-stat-card label="{{ __('owner.total_visitors') }}" value="{{ $visits }}" icon="👁️" color="bg-indigo-50 text-indigo-600" />
        <x-stat-card label="{{ __('owner.visitors_this_month') }}" value="{{ $thisMonthVisits }}" icon="📅" color="bg-emerald-50 text-emerald-600" />
        <x-stat-card label="{{ __('owner.rating') }}" value="{{ $rating > 0 ? $rating.' / 5' : '—' }}" icon="⭐" color="bg-amber-50 text-amber-600" />
        <x-stat-card label="{{ __('owner.open_complaints') }}" value="{{ $complaints }}" icon="⚠️" color="bg-red-50 text-red-600" />
    </div>

    @if($pendingOrders > 0)
        <a href="{{ route('owner.orders') }}" class="block mb-6 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 text-sm font-medium hover:bg-amber-100">
            🔔 {{ __('owner.new_orders_alert', ['count' => $pendingOrders]) }}
        </a>
    @endif

    <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
        <h3 class="font-bold text-gray-900 mb-3">{{ __('owner.sales_this_month') }}</h3>
        <canvas id="salesChart" height="100"></canvas>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto">
        <div class="flex items-center justify-between px-5 pt-4 pb-3">
            <h3 class="font-bold text-gray-900">{{ __('owner.recent_orders') }}</h3>
            <a href="{{ route('owner.orders') }}" class="text-xs text-brand-600 font-semibold hover:underline">{{ __('common.view') }} all →</a>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                    <th class="px-4 py-3">{{ __('owner.table_order') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_customer') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_product') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_qty') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_date') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr class="border-b border-gray-100">
                        <td class="px-4 py-3 font-semibold text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-4 py-3">{{ $order->customer->name }}</td>
                        <td class="px-4 py-3">{{ $order->product->name }}</td>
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
                            <span class="text-xs rounded-full px-2.5 py-1 capitalize {{ $badge }}">{{ __('common.'.$order->status) }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-gray-400">{{ __('owner.no_orders_yet') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection

@section('scripts')
<script>
    const sales = @json($monthlySales->map(fn ($s) => ['day' => $s->day, 'total' => $s->total]));
    new Chart(document.getElementById('salesChart'), {
        type: 'line',
        data: {
            labels: sales.map(s => s.day),
            datasets: [{ label: 'Orders', data: sales.map(s => s.total), borderColor: '#208b72', backgroundColor: 'rgba(32,139,114,0.1)', fill: true, tension: 0.4 }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
</script>
@endsection
