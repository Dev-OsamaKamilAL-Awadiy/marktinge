@extends('layouts.app')

@section('title', __('admin.title_dashboard'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.admin_dashboard') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('admin.admin_dashboard_desc') }}</p>
        </div>
        <span class="inline-flex items-center gap-2 text-sm text-green-600 bg-green-50 border border-green-200 rounded-lg px-3 py-1.5 w-fit">
            <span class="w-2 h-2 rounded-full bg-green-500 animate-pulse"></span>
            {{ $online }} user(s) online now
        </span>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <x-stat-card label="{{ __('admin.total_users') }}" value="{{ $users }}" icon="👥" color="bg-blue-50 text-blue-600" />
        <x-stat-card label="{{ __('admin.pharmacy_owners') }}" value="{{ $owners }}" icon="🏪" color="bg-brand-50 text-brand-600" />
        <x-stat-card label="{{ __('admin.customers') }}" value="{{ $customers }}" icon="👤" color="bg-purple-50 text-purple-600" />
        <x-stat-card label="{{ __('admin.pending_approvals') }}" value="{{ $pending }}" icon="⏳" color="bg-amber-50 text-amber-600" />
        <x-stat-card label="{{ __('admin.total_orders') }}" value="{{ $orders }}" icon="📦" color="bg-cyan-50 text-cyan-600" />
        <x-stat-card label="{{ __('admin.open_complaints') }}" value="{{ $complaints }}" icon="⚠️" color="bg-red-50 text-red-600" />
        <x-stat-card label="{{ __('admin.visits_this_month') }}" value="{{ $visitsThisMonth }}" icon="👁️" color="bg-emerald-50 text-emerald-600" />
        <x-stat-card label="{{ __('admin.searches_this_month') }}" value="{{ $searchesThisMonth }}" icon="🔍" color="bg-indigo-50 text-indigo-600" />
    </div>

    @if($pending > 0)
        <a href="{{ route('admin.users', ['status' => 'pending']) }}" class="block mb-6 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 text-sm font-medium hover:bg-amber-100">
            ⚠️ {{ __('admin.pending_approval_alert', ['count' => $pending]) }}
        </a>
    @endif

    <div class="grid lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="font-bold text-gray-900 mb-3">{{ __('admin.visits_current_month') }}</h3>
            <canvas id="visitsChart" height="120"></canvas>
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="font-bold text-gray-900 mb-3">{{ __('admin.orders_current_month') }}</h3>
            <canvas id="ordersChart" height="120"></canvas>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="font-bold text-gray-900 mb-3">{{ __('admin.top_searched_items') }}</h3>
            @if($topSearches->isEmpty())
                <p class="text-sm text-gray-400">{{ __('admin.no_search_data') }}</p>
            @else
                <div class="space-y-2">
                    @foreach($topSearches as $s)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-700">{{ $s->term }}</span>
                            <span class="font-semibold text-gray-900">{{ $s->total }}×</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="font-bold text-gray-900 mb-3">{{ __('admin.top_requested_products') }}</h3>
            @if($topProducts->isEmpty())
                <p class="text-sm text-gray-400">{{ __('admin.no_orders_data') }}</p>
            @else
                <div class="space-y-2">
                    @foreach($topProducts as $p)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-700">{{ $p->product->name ?? 'Deleted product' }}</span>
                            <span class="font-semibold text-gray-900">{{ $p->total_qty }} units</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
<script>
    const visits = @json($monthlyVisitors->map(fn ($v) => ['day' => $v->day, 'total' => $v->total]));
    const orders = @json($monthlyOrders->map(fn ($v) => ['day' => $v->day, 'total' => $v->total]));

    new Chart(document.getElementById('visitsChart'), {
        type: 'line',
        data: {
            labels: visits.map(v => v.day),
            datasets: [{ label: 'Visits', data: visits.map(v => v.total), borderColor: '#2ead8c', backgroundColor: 'rgba(46,173,140,0.1)', fill: true, tension: 0.4 }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('ordersChart'), {
        type: 'bar',
        data: {
            labels: orders.map(o => o.day),
            datasets: [{ label: 'Orders', data: orders.map(o => o.total), backgroundColor: '#208b72' }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
</script>
@endsection
