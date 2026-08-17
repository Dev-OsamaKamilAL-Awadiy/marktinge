@php
    $user = auth()->user();
    $menu = match ($user->role) {
        'admin' => [
            ['route' => 'admin.dashboard', 'label' => __('common.dashboard'), 'icon' => '📊'],
            ['route' => 'admin.users', 'label' => __('admin.title_users'), 'icon' => '👥'],
            ['route' => 'admin.orders', 'label' => __('admin.title_orders'), 'icon' => '📦'],
            ['route' => 'admin.complaints', 'label' => __('admin.title_complaints'), 'icon' => '⚠️'],
            ['route' => 'admin.reports', 'label' => __('admin.monthly_reports'), 'icon' => '📈'],
        ],
        'owner' => [
            ['route' => 'owner.dashboard', 'label' => __('common.dashboard'), 'icon' => '📊'],
            ['route' => 'owner.products', 'label' => __('owner.my_products'), 'icon' => '💊'],
            ['route' => 'owner.orders', 'label' => __('owner.title_orders'), 'icon' => '📦'],
            ['route' => 'owner.analytics', 'label' => __('owner.title_analytics'), 'icon' => '📈'],
            ['route' => 'owner.reports', 'label' => __('owner.monthly_reports'), 'icon' => '📋'],
            ['route' => 'owner.complaints', 'label' => __('owner.title_complaints'), 'icon' => '⚠️'],
        ],
        default => [
            ['route' => 'customer.dashboard', 'label' => __('common.dashboard'), 'icon' => '📊'],
            ['route' => 'customer.orders', 'label' => __('customer.title_orders'), 'icon' => '📦'],
            ['route' => 'customer.complaints', 'label' => __('customer.my_complaints'), 'icon' => '⚠️'],
        ],
    };
@endphp

<nav class="py-6 px-6 space-y-1 text-sm">
    <a href="{{ route('home') }}" class="flex items-center gap-2 px-3 py-2 rounded-lg text-brand-100 hover:bg-brand-800">
        <span>🏠</span> {{ __('common.public_site') }}
    </a>
    @foreach($menu as $item)
        <a href="{{ route($item['route']) }}"
           class="flex items-center gap-3 px-3 py-2 rounded-lg {{ request()->routeIs($item['route']) ? 'bg-brand-700 font-semibold text-white' : 'text-brand-100 hover:bg-brand-800' }}">
            <span>{{ $item['icon'] }}</span> {{ $item['label'] }}
        </a>
    @endforeach
</nav>
