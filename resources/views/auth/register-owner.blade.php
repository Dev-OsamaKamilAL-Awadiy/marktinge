@extends('layouts.app')

@section('title', __('auth.title_owner_register'))

@section('content')
    <div class="max-w-2xl mx-auto py-12">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold text-gray-900">{{ __('auth.owner_registration') }}</h1>
            <p class="text-sm text-gray-500 mt-2">
                {{ __('auth.owner_registration_desc') }}
            </p>
        </div>

        <form method="POST" action="{{ route('register.owner.submit') }}" enctype="multipart/form-data" class="bg-white border border-gray-200 rounded-2xl p-6 space-y-5 shadow-sm">
            @csrf

            <div>
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3">{{ __('auth.personal_info') }}</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.your_name') }} *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.phone_digits') }} *</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" required inputmode="numeric" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <p class="text-xs text-gray-400 mt-1">{{ __('auth.phone_hint') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.pharmacy_name') }} *</label>
                        <input type="text" name="pharmacy_name" value="{{ old('pharmacy_name') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.contact_numbers') }} *</label>
                        <input type="text" name="contact_numbers" value="{{ old('contact_numbers') }}" required placeholder="{{ __('auth.contact_placeholder') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.address') }}</label>
                        <input type="text" name="address" value="{{ old('address') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                </div>
            </div>

            <hr>

            <div>
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3">{{ __('auth.verification_docs') }}</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.cr_copy') }} *</label>
                        <input type="file" name="cr_file" required accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:text-brand-700 file:px-3 file:py-1.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.photo_holding_cr') }} *</label>
                        <input type="file" name="cr_photo" required accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:text-brand-700 file:px-3 file:py-1.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.personal_id') }} *</label>
                        <input type="file" name="id_file" required accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:text-brand-700 file:px-3 file:py-1.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.photo_holding_id') }} *</label>
                        <input type="file" name="id_photo" required accept="image/*" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm file:mr-3 file:rounded file:border-0 file:bg-brand-50 file:text-brand-700 file:px-3 file:py-1.5">
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">{{ __('auth.docs_note') }}</p>
            </div>

            <hr>

            <div>
                <h2 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3">{{ __('auth.account_security') }}</h2>
                <div class="grid md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('common.password') }} *</label>
                        <input type="password" name="password" required minlength="6" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('auth.confirm_password') }} *</label>
                        <input type="password" name="password_confirmation" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                    </div>
                </div>
            </div>

            <button class="w-full bg-brand-600 text-white rounded-lg py-3 text-sm font-bold hover:bg-brand-700">{{ __('auth.submit_registration') }}</button>
        </form>

        <p class="text-center text-sm text-gray-500 mt-5">
            {{ __('auth.already_account') }} <a href="{{ route('login') }}" class="text-brand-600 font-semibold hover:underline">{{ __('common.login') }}</a>
        </p>
    </div>
@endsection
