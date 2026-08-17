@extends('layouts.app')

@section('title', __('auth.title_register'))

@section('content')
    <div class="max-w-2xl mx-auto py-16">
        <div class="text-center mb-8">
            <div class="w-16 h-16 mx-auto rounded-2xl bg-brand-600 text-white flex items-center justify-center text-3xl mb-3">✚</div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('auth.create_account') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('auth.choose_account_type') }}</p>
        </div>

        <div class="grid md:grid-cols-2 gap-5">
            <a href="{{ route('register.owner') }}" class="bg-white border-2 border-gray-200 rounded-2xl p-6 hover:border-brand-500 hover:shadow-lg transition text-center block">
                <div class="w-14 h-14 mx-auto rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-2xl mb-3">🏪</div>
                <h2 class="font-bold text-gray-900">{{ __('auth.pharmacy_owner') }}</h2>
                <p class="text-sm text-gray-500 mt-2">
                    {{ __('auth.pharmacy_owner_desc') }}
                </p>
                <span class="inline-block mt-4 text-sm font-semibold text-brand-600">{{ __('auth.create_owner_account') }} →</span>
            </a>

            <a href="{{ route('register.customer') }}" class="bg-white border-2 border-gray-200 rounded-2xl p-6 hover:border-brand-500 hover:shadow-lg transition text-center block">
                <div class="w-14 h-14 mx-auto rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-2xl mb-3">👤</div>
                <h2 class="font-bold text-gray-900">{{ __('auth.regular_customer') }}</h2>
                <p class="text-sm text-gray-500 mt-2">
                    {{ __('auth.customer_desc') }}
                </p>
                <span class="inline-block mt-4 text-sm font-semibold text-brand-600">{{ __('auth.create_customer_account') }} →</span>
            </a>
        </div>

        <p class="text-center text-sm text-gray-500 mt-6">
            {{ __('auth.already_account') }}
            <a href="{{ route('login') }}" class="text-brand-600 font-semibold hover:underline">{{ __('common.login') }}</a>
        </p>
    </div>
@endsection
