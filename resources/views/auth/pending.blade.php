@extends('layouts.app')

@section('title', __('auth.title_pending'))

@section('content')
    <div class="max-w-lg mx-auto py-20 text-center">
        <div class="w-20 h-20 mx-auto rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center text-4xl mb-5">⏳</div>
        <h1 class="text-2xl font-bold text-gray-900">{{ __('auth.pending_approval') }}</h1>
        <p class="text-sm text-gray-500 mt-3 max-w-md mx-auto">
            {{ __('auth.pending_desc') }}
        </p>
        <div class="mt-6 flex flex-col sm:flex-row justify-center gap-3">
            <a href="{{ route('home') }}" class="bg-brand-600 text-white rounded-lg px-6 py-3 text-sm font-semibold hover:bg-brand-700">{{ __('auth.back_to_home') }}</a>
            <a href="{{ route('login') }}" class="bg-white border border-gray-300 rounded-lg px-6 py-3 text-sm font-semibold text-gray-700 hover:border-brand-400">{{ __('auth.check_login') }}</a>
        </div>
    </div>
@endsection
