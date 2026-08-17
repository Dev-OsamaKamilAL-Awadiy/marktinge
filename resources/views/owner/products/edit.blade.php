@extends('layouts.app')

@section('title', __('owner.title_edit_product'))

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('owner.edit_product') }}</h1>

        <form method="POST" action="{{ route('owner.products.update', $product) }}" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4 shadow-sm">
            @csrf
            @method('PUT')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('owner.medicine_name') }} *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('owner.category_field') }}</label>
                    <input type="text" name="category" value="{{ old('category', $product->category) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('owner.price_field') }} *</label>
                    <input type="number" name="price" value="{{ old('price', $product->price) }}" step="0.01" min="0" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('owner.quantity_field') }} *</label>
                    <input type="number" name="quantity" value="{{ old('quantity', $product->quantity) }}" min="0" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('owner.new_image') }}</label>
                    <input type="file" name="image" accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:text-brand-700 file:px-3 file:py-1.5">
                    @if($product->image)<p class="text-xs text-gray-400 mt-1">{{ __('owner.current_image_note') }}</p>@endif
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('owner.description_field') }}</label>
                <textarea name="description" rows="4" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">{{ old('description', $product->description) }}</textarea>
            </div>

            <div class="flex gap-3">
                <button class="bg-brand-600 text-white rounded-lg px-6 py-2.5 text-sm font-bold hover:bg-brand-700">{{ __('common.save') }}</button>
                <a href="{{ route('owner.products') }}" class="bg-white border border-gray-300 rounded-lg px-6 py-2.5 text-sm font-semibold text-gray-700 hover:border-brand-400">{{ __('common.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
