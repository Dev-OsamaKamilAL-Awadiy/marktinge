@extends('layouts.app')

@section('title', __('owner.my_products'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('owner.my_products') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('owner.my_products_desc') }}</p>
        </div>
        <a href="{{ route('owner.products.create') }}" class="bg-brand-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-brand-700 w-fit">+ {{ __('owner.add_product') }}</a>
    </div>

    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                    <th class="px-4 py-3">{{ __('owner.table_product_col') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_category') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_price') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_quantity') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_orders_col') }}</th>
                    <th class="px-4 py-3">{{ __('owner.table_status') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('common.edit') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">💊</div>
                                <div>
                                    <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                    <p class="text-xs text-gray-400 truncate max-w-[180px]">{{ $product->description }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $product->category ?? '—' }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-900">${{ number_format($product->price, 2) }}</td>
                        <td class="px-4 py-3 {{ $product->quantity === 0 ? 'text-red-600 font-semibold' : '' }}">{{ $product->quantity }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $product->orders_count }}</td>
                        <td class="px-4 py-3">
                            @if($product->is_out_of_stock)
                                <span class="text-xs rounded-full px-2.5 py-1 bg-red-50 text-red-700">{{ __('owner.out_of_stock') }}</span>
                            @elseif($product->quantity === 0)
                                <span class="text-xs rounded-full px-2.5 py-1 bg-amber-50 text-amber-700">{{ __('owner.sold_out') }}</span>
                            @else
                                <span class="text-xs rounded-full px-2.5 py-1 bg-green-50 text-green-700">{{ __('owner.available') }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end items-center gap-2">
                                <form method="POST" action="{{ route('owner.products.toggle', $product) }}">
                                    @csrf
                                    <button class="text-xs font-semibold {{ $product->is_out_of_stock ? 'text-green-600 hover:underline' : 'text-amber-600 hover:underline' }}">
                                        {{ $product->is_out_of_stock ? __('owner.mark_available') : __('owner.mark_out_of_stock') }}
                                    </button>
                                </form>
                                <a href="{{ route('owner.products.edit', $product) }}" class="text-brand-600 hover:underline text-xs font-semibold">{{ __('common.edit') }}</a>
                                <form method="POST" action="{{ route('owner.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 text-xs">{{ __('common.delete') }}</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-16 text-center text-gray-400">
                        <p class="text-4xl mb-3">💊</p>
                        <p>{{ __('owner.no_products') }}</p>
                        <a href="{{ route('owner.products.create') }}" class="inline-block mt-3 text-brand-600 font-semibold hover:underline">{{ __('owner.add_first_product') }} →</a>
                    </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $products->links() }}</div>
@endsection
