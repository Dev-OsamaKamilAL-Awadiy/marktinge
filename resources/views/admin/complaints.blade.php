@extends('layouts.app')

@section('title', __('admin.title_complaints'))

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.customer_complaints') }}</h1>
        <p class="text-sm text-gray-500 mt-1">{{ __('admin.customer_complaints_desc') }}</p>
    </div>

    <div class="space-y-4 pb-8">
        @forelse($complaints as $complaint)
            <div class="bg-white border border-gray-200 rounded-xl p-5">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-lg bg-red-50 text-red-600 flex items-center justify-center">⚠️</span>
                        <div>
                            <p class="font-semibold text-gray-900 text-sm">{{ $complaint->subject }}</p>
                            <p class="text-xs text-gray-400">
                                {{ __('admin.complaint_number') }}{{ $complaint->id }} &middot; {{ __('admin.complaint_by') }} {{ $complaint->customer->name }}
                                &middot; {{ __('admin.complaint_against') }} {{ $complaint->pharmacy->pharmacy_name }}
                                &middot; {{ $complaint->created_at->format('M d, Y H:i') }}
                            </p>
                        </div>
                    </div>
                    <span class="text-xs rounded-full px-2.5 py-1 capitalize {{ $complaint->status === 'open' ? 'bg-red-50 text-red-700' : 'bg-green-50 text-green-700' }}">{{ __('common.' . $complaint->status) }}</span>
                </div>
                <p class="text-sm text-gray-600 mt-3">{{ $complaint->message }}</p>

                @if($complaint->response)
                    <div class="mt-3 rounded-lg bg-green-50 border border-green-200 p-3 text-sm text-green-800">
                        <strong>{{ __('admin.resolution') }}</strong> {{ $complaint->response }}
                    </div>
                @endif

                @if($complaint->status === 'open')
                    <form method="POST" action="{{ route('admin.complaints.resolve', $complaint) }}" class="mt-3 flex gap-2">
                        @csrf
                        <input type="text" name="response" placeholder="{{ __('admin.resolution_note') }}" class="flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <button class="bg-green-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-green-700">{{ __('common.mark_resolved') }}</button>
                    </form>
                @endif
            </div>
        @empty
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">✅</p>
                <p>{{ __('admin.no_complaints') }}</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $complaints->links() }}</div>
@endsection
