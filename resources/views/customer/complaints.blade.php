@extends('layouts.app')

@section('title', __('customer.title_complaints'))

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('customer.my_complaints') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('customer.my_complaints_desc') }}</p>
    </div>

    <div class="space-y-4 pb-8">
        @forelse($complaints as $complaint)
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">{{ $complaint->subject }}</p>
                        <p class="text-xs text-gray-400">
                            {{ __('customer.complaint_number') }}{{ $complaint->id }} &middot; {{ __('customer.complaint_against') }} {{ $complaint->pharmacy->pharmacy_name }} &middot; {{ $complaint->created_at->format('M d, Y H:i') }}
                        </p>
                    </div>
                    <span class="text-xs rounded-full px-2.5 py-1 capitalize {{ $complaint->status === 'open' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">
                        {{ __($complaint->status) }}
                    </span>
                </div>
                <p class="text-sm text-gray-600 mt-3">{{ $complaint->message }}</p>
                @if($complaint->response)
                    <div class="mt-3 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-800">
                        <strong>{{ __('customer.admin_response') }}:</strong> {{ $complaint->response }}
                    </div>
                @endif
            </div>
        @empty
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">✅</p>
                <p>{{ __('customer.no_complaints') }}</p>
                <p class="text-xs mt-2">{{ __('customer.complaints_hint') }}</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $complaints->links() }}</div>
@endsection
