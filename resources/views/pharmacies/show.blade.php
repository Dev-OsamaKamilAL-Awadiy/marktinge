@extends('layouts.app')

@section('title', $pharmacy->pharmacy_name)

@section('content')
    <div class="py-6 pb-10">
        <nav class="text-xs text-gray-400 mb-4">
            <a href="{{ route('home') }}" class="hover:text-brand-600">{{ __('common.home') }}</a> <span>/</span>
            <a href="{{ route('pharmacies.index') }}" class="hover:text-brand-600">{{ __('pharmacies.title_index') }}</a> <span>/</span>
            <span>{{ $pharmacy->pharmacy_name }}</span>
        </nav>

        <div class="bg-white border border-gray-200 rounded-2xl p-6 mb-8">
            <div class="flex flex-col md:flex-row md:items-center gap-4 justify-between">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-2xl font-bold">{{ substr($pharmacy->pharmacy_name, 0, 1) }}</div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">{{ $pharmacy->pharmacy_name }}</h1>
                        <p class="text-sm text-gray-500 mt-1">{{ __('pharmacies.owned_by') }} {{ $pharmacy->name }}</p>
                        <p class="text-sm text-gray-500">{{ $pharmacy->address ?? __('customer.location_not_set') }} &middot; 📞 {{ $pharmacy->contact_numbers ?? __('common.none') }}</p>
                    </div>
                </div>
                <div class="flex flex-col items-start md:items-end gap-1">
                    @php($avg = $pharmacy->averageRating())
                    <div class="flex items-center gap-1">
                        @for($i = 1; $i <= 5; $i++)
                            <span class="text-lg star {{ $avg >= $i ? 'active' : '' }}">★</span>
                        @endfor
                    </div>
                    <p class="text-xs text-gray-400">
                        {{ $avg > 0 ? $avg.' / 5' : __('pharmacies.no_ratings') }}
                        ({{ $pharmacy->receivedReviews()->count() }} {{ __('common.reviews') }})
                    </p>
                </div>
            </div>
        </div>

        @if($pharmacy->isOwner() && $pharmacy->id === auth()->id())
            <div class="rounded-lg bg-amber-50 border border-amber-200 text-amber-800 px-4 py-3 text-sm mb-6">
                {{ __('pharmacies.your_pharmacy_page') }} <a href="{{ route('owner.products') }}" class="underline font-semibold">{{ __('common.dashboard') }}</a>.
            </div>
        @endif

        <h2 class="text-lg font-bold text-gray-900 mb-3">{{ __('pharmacies.available_products') }} ({{ $products->count() }})</h2>
        @if($products->isEmpty())
            <p class="text-gray-400 text-sm mb-8">{{ __('pharmacies.no_products') }}</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
                @foreach($products as $product)
                    <div class="bg-white border border-gray-200 rounded-xl p-4 flex flex-col">
                        <div class="h-28 rounded-lg bg-gray-100 flex items-center justify-center text-4xl mb-3">💊</div>
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h3 class="font-semibold text-gray-900 text-sm">{{ $product->name }}</h3>
                                @if($product->category)<span class="text-[11px] text-brand-600 bg-brand-50 rounded px-1.5 py-0.5">{{ $product->category }}</span>@endif
                            </div>
                            <span class="font-bold text-brand-700">${{ number_format($product->price, 2) }}</span>
                        </div>
                        @if($product->description)
                            <p class="text-xs text-gray-400 mt-2 line-clamp-2">{{ $product->description }}</p>
                        @endif
                        <div class="mt-auto pt-3">
                            @if($product->isAvailable())
                                <p class="text-xs text-green-600 mb-2">{{ $product->quantity }} {{ __('common.units_in_stock') }}</p>
                                @auth
                                    @if(auth()->user()->isCustomer())
                                        <form method="POST" action="{{ route('orders.store') }}" class="flex items-center gap-2">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->quantity }}" class="w-20 rounded-lg border border-gray-300 px-2 py-1.5 text-sm">
                                            <button class="flex-1 bg-brand-600 text-white rounded-lg px-3 py-1.5 text-sm font-semibold hover:bg-brand-700">{{ __('pharmacies.request') }}</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">{{ __('pharmacies.login_as_customer') }}</span>
                                    @endif
                                @else
                                    <a href="{{ route('login') }}" class="block text-center bg-brand-600 text-white rounded-lg px-3 py-1.5 text-sm font-semibold hover:bg-brand-700">{{ __('pharmacies.login_to_order') }}</a>
                                @endauth
                            @else
                                <span class="inline-flex items-center gap-1 rounded-full bg-red-50 text-red-600 px-3 py-1 text-xs font-semibold">✕ {{ __('common.out_of_stock') }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

        @auth
            @if(auth()->user()->isCustomer() && $pharmacy->id !== auth()->id())
                <div class="grid md:grid-cols-2 gap-6 mb-8">
                    <div class="bg-white border border-gray-200 rounded-xl p-5">
                        <h3 class="font-bold text-gray-900 mb-3">{{ __('pharmacies.rate_this_pharmacy') }}</h3>
                        @if($myReview = $pharmacy->receivedReviews()->where('customer_id', auth()->id())->first())
                            <p class="text-sm text-gray-500 mb-2">{{ __('pharmacies.already_rated') }} <strong>{{ $myReview->rating }}/5</strong>.</p>
                        @endif
                        <form method="POST" action="{{ route('reviews.store') }}">
                            @csrf
                            <input type="hidden" name="pharmacy_id" value="{{ $pharmacy->id }}">
                            <div class="mb-3 flex gap-1 text-2xl">
                                @for($i = 1; $i <= 5; $i++)
                                    <button type="button" data-star="{{ $i }}" class="star rating-star">★</button>
                                @endfor
                            </div>
                            <input type="hidden" name="rating" id="rating-input" value="5">
                            <textarea name="comment" rows="3" placeholder="{{ __('pharmacies.write_comment') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none"></textarea>
                            <button class="mt-3 w-full bg-brand-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-brand-700">{{ __('pharmacies.submit_review') }}</button>
                        </form>
                    </div>

                    <div class="bg-white border border-gray-200 rounded-xl p-5">
                        <h3 class="font-bold text-gray-900 mb-1">{{ __('pharmacies.file_complaint') }}</h3>
                        <p class="text-xs text-gray-400 mb-3">{{ __('pharmacies.file_complaint_desc') }}</p>
                        <form method="POST" action="{{ route('complaints.store') }}">
                            @csrf
                            <input type="hidden" name="pharmacy_id" value="{{ $pharmacy->id }}">
                            <input type="text" name="subject" placeholder="{{ __('pharmacies.complaint_subject') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm mb-2 focus:ring-2 focus:ring-brand-500 outline-none">
                            <textarea name="message" rows="3" placeholder="{{ __('pharmacies.describe_problem') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none"></textarea>
                            <button class="mt-3 w-full bg-red-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-red-700">{{ __('pharmacies.submit_complaint') }}</button>
                        </form>
                    </div>
                </div>
            @endif
        @endauth

        <h2 id="reviews" class="text-lg font-bold text-gray-900 mb-3">{{ __('pharmacies.customer_reviews') }}</h2>
        @if($reviews->isEmpty())
            <p class="text-gray-400 text-sm">{{ __('pharmacies.no_reviews') }}</p>
        @else
            <div class="space-y-3">
                @foreach($reviews as $review)
                    <div class="bg-white border border-gray-200 rounded-xl p-4">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-gray-900">{{ $review->customer->name }}</p>
                            <span class="text-xs text-gray-400">{{ $review->created_at->format('M d, Y') }}</span>
                        </div>
                        <div class="flex gap-0.5 my-1">
                            @for($i = 1; $i <= 5; $i++)
                                <span class="text-sm star {{ $review->rating >= $i ? 'active' : '' }}">★</span>
                            @endfor
                        </div>
                        @if($review->comment)
                            <p class="text-sm text-gray-600">{{ $review->comment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection

@section('scripts')
<script>
    document.querySelectorAll('.rating-star').forEach(btn => {
        btn.addEventListener('click', () => {
            const value = btn.dataset.star;
            document.getElementById('rating-input').value = value;
            document.querySelectorAll('.rating-star').forEach(b => {
                b.classList.toggle('active', parseInt(b.dataset.star) <= parseInt(value));
            });
        });
    });
</script>
@endsection
