@extends('layouts.app')

@section('title', __('owner.title_analytics'))

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('owner.analytics_reports') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('owner.analytics_desc') }}</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <div class="flex items-center justify-between mb-3">
                <h3 class="font-bold text-gray-900">{{ __('owner.visitors_last_30') }}</h3>
                <span class="text-sm font-bold text-brand-700">{{ $totalVisits }} total</span>
            </div>
            <canvas id="visitsChart" height="120"></canvas>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="font-bold text-gray-900 mb-3">{{ __('owner.sales_over_time') }}</h3>
            <canvas id="salesChart" height="120"></canvas>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="font-bold text-gray-900 mb-3">{{ __('owner.most_searched') }}</h3>
            @if($topSearches->isEmpty())
                <p class="text-sm text-gray-400">{{ __('owner.no_search_data') }}</p>
            @else
                <div class="space-y-2">
                    @foreach($topSearches as $s)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-700">🔍 {{ $s->term }}</span>
                            <span class="font-semibold">{{ $s->total }}×</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="font-bold text-gray-900 mb-3">{{ __('owner.top_requested') }}</h3>
            @if($topProducts->isEmpty())
                <p class="text-sm text-gray-400">{{ __('owner.no_order_data') }}</p>
            @else
                <div class="space-y-2">
                    @foreach($topProducts as $p)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-700">💊 {{ $p->product->name ?? 'Deleted product' }}</span>
                            <span class="font-semibold">{{ $p->total_qty }} {{ __('common.units') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-5">
            <h3 class="font-bold text-gray-900 mb-3">{{ __('owner.demand_by_category') }}</h3>
            @if($demandByCategory->isEmpty())
                <p class="text-sm text-gray-400">{{ __('owner.no_category_data') }}</p>
            @else
                <div class="space-y-2">
                    @foreach($demandByCategory as $c)
                        <div class="flex items-center justify-between text-sm">
                            <span class="text-gray-700">🗂️ {{ $c->category }}</span>
                            <span class="font-semibold">{{ $c->total_qty }} {{ __('common.units') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection

@section('scripts')
<script>
    const visits = @json($visitsByDay->map(fn ($v) => ['day' => $v->day, 'total' => $v->total]));
    const sales = @json($salesByMonth->map(fn ($s) => ['month' => $s->month, 'total' => $s->total_qty]));

    new Chart(document.getElementById('visitsChart'), {
        type: 'line',
        data: {
            labels: visits.map(v => v.day),
            datasets: [{ label: 'Visitors', data: visits.map(v => v.total), borderColor: '#208b72', backgroundColor: 'rgba(32,139,114,0.1)', fill: true, tension: 0.4 }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('salesChart'), {
        type: 'bar',
        data: {
            labels: sales.map(s => s.month),
            datasets: [{ label: 'Units sold', data: sales.map(s => s.total), backgroundColor: '#2ead8c' }]
        },
        options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
</script>
@endsection
