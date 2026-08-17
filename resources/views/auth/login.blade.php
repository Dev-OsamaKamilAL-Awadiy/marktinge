@extends('layouts.app')

@section('title', __('auth.title_login'))

@section('content')
    <div class="max-w-md mx-auto py-16">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-600 text-white flex items-center justify-center text-3xl mb-3">✚</div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('auth.welcome_back') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('auth.login_subtitle') }}</p>
        </div>

        <form method="POST" action="{{ route('login') }}" class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4 shadow-sm">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.username_phone_email') }}</label>
                <input type="text" name="login" value="{{ old('login') }}" required autofocus
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.password') }}</label>
                <input type="password" name="password" required
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none">
            </div>
            <div class="flex items-center justify-between text-sm">
                <label class="flex items-center gap-2 text-gray-500">
                    <input type="checkbox" name="remember" class="rounded"> {{ __('auth.remember_me') }}
                </label>
                <a href="{{ route('home') }}" class="text-brand-600 hover:underline">{{ __('auth.back_to_home') }}</a>
            </div>
            <button class="w-full bg-brand-600 text-white rounded-lg py-2.5 text-sm font-semibold hover:bg-brand-700">{{ __('auth.login_button') }}</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            {{ __('auth.no_account') }}
            <a href="{{ route('register') }}" class="text-brand-600 font-semibold hover:underline">{{ __('auth.register_here') }}</a>
        </p>
    </div>
@endsection
