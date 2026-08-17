@extends('layouts.app')

@section('title', __('auth.title_customer_register'))

@section('content')
    <div class="max-w-md mx-auto py-12">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900">{{ __('auth.customer_registration') }}</h1>
            <p class="text-sm text-gray-500 mt-2">{{ __('auth.customer_registration_desc') }}</p>
        </div>

        <form method="POST" action="{{ route('register.customer.submit') }}" class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4 shadow-sm">
            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.full_name') }} *</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="{{ __('auth.full_name_placeholder') }}"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.phone_number') }} *</label>
                <input type="text" name="phone" value="{{ old('phone') }}" required inputmode="numeric"
                       class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                <p class="text-xs text-gray-400 mt-1">{{ __('auth.phone_digit_hint') }}</p>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.address') }}</label>
                <input type="text" name="address" value="{{ old('address') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.password') }} *</label>
                    <input type="password" name="password" required minlength="6" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.confirm') }} *</label>
                    <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>

            <button class="w-full bg-brand-600 text-white rounded-lg py-2.5 text-sm font-bold hover:bg-brand-700">{{ __('auth.create_account_button') }}</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            {{ __('auth.already_account') }} <a href="{{ route('login') }}" class="text-brand-600 font-semibold hover:underline">{{ __('common.login') }}</a>
        </p>
    </div>
@endsection
