@extends('layouts.app')

@section('title', __('notifications.title'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('notifications.notifications') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('notifications.notifications_desc') }}</p>
        </div>
        <form method="POST" action="{{ route('notifications.read-all') }}">
            @csrf
            <button class="bg-white border border-gray-300 rounded-lg px-4 py-2 text-sm font-semibold text-gray-700 hover:border-brand-400">{{ __('notifications.mark_all_read') }}</button>
        </form>
    </div>

    <div class="space-y-3 pb-8">
        @forelse($notifications as $notification)
            <div class="bg-white border border-gray-200 rounded-xl p-4 flex items-start gap-3 {{ $notification->is_read ? '' : 'border-l-4 border-l-brand-500' }}">
                <span class="w-9 h-9 rounded-lg bg-brand-50 text-brand-700 flex items-center justify-center">
                    {{ match ($notification->type) {
                        'login' => '🔐',
                        'order' => '📦',
                        'complaint' => '⚠️',
                        'approval' => '✅',
                        'account-created' => '👤',
                        'owner-registration' => '🏪',
                        'customer-registration' => '👤',
                        default => '🔔',
                    } }}
                </span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center justify-between gap-2">
                        <p class="font-semibold text-gray-900 text-sm">{{ $notification->title }}</p>
                        <span class="text-xs text-gray-400 shrink-0">{{ $notification->created_at->diffForHumans() }}</span>
                    </div>
                    @if($notification->body)
                        <p class="text-sm text-gray-600 mt-0.5">{{ $notification->body }}</p>
                    @endif
                    <div class="mt-2 flex items-center gap-3">
                        @if($notification->link)
                            <a href="{{ $notification->link }}" class="text-xs text-brand-600 font-semibold hover:underline">{{ __('notifications.view') }} →</a>
                        @endif
                        @if(! $notification->is_read)
                            <form method="POST" action="{{ route('notifications.read', $notification) }}">
                                @csrf
                                <button class="text-xs text-gray-400 hover:text-gray-700">{{ __('notifications.mark_read') }}</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-16 text-gray-400">
                <p class="text-4xl mb-3">🔔</p>
                <p>{{ __('notifications.no_notifications') }}</p>
            </div>
        @endforelse
    </div>

    <div class="mt-5">{{ $notifications->links() }}</div>
@endsection
