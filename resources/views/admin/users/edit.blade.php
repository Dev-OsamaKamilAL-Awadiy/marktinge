@extends('layouts.app')

@section('title', __('admin.title_edit_user'))

@section('content')
    <div class="max-w-3xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ __('admin.edit_user') }}</h1>
        <p class="text-sm text-gray-500 mb-6">{{ __('admin.edit_user_desc') }}</p>

        @if($user->isOwner())
            <div class="bg-white border border-gray-200 rounded-xl p-5 mb-6">
                <h2 class="font-bold text-gray-900 mb-3">{{ __('admin.verification_documents') }}</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                    @foreach([
                        ['label' => __('admin.commercial_register'), 'file' => $user->cr_file, 'icon' => '📋'],
                        ['label' => __('admin.photo_holding_cr'), 'file' => $user->cr_photo, 'icon' => '📸'],
                        ['label' => __('admin.personal_id'), 'file' => $user->id_file, 'icon' => '🪪'],
                        ['label' => __('admin.photo_holding_id'), 'file' => $user->id_photo, 'icon' => '📸'],
                    ] as $doc)
                        <div class="border border-gray-200 rounded-lg p-3">
                            <p class="text-xs text-gray-400 mb-2">{{ $doc['icon'] }} {{ $doc['label'] }}</p>
                            @if($doc['file'] && \Illuminate\Support\Facades\Storage::disk('public')->exists($doc['file']))
                                <a href="{{ asset('storage/'.$doc['file']) }}" target="_blank" class="text-xs text-brand-600 font-semibold hover:underline">{{ __('common.view_document') }} ↗</a>
                            @else
                                <span class="text-xs text-gray-400">{{ __('common.not_uploaded') }}</span>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4 shadow-sm">
            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.full_name') }} *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.phone_digits') }} *</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.role_label') }}</label>
                    <select name="role" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <option value="customer" @selected($user->role === 'customer')>Customer</option>
                        <option value="owner" @selected($user->role === 'owner')>Pharmacy Owner</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.table_status') }}</label>
                    <select name="status" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <option value="pending" @selected($user->status === 'pending')>{{ __('common.pending') }}</option>
                        <option value="approved" @selected($user->status === 'approved')>{{ __('common.approved') }}</option>
                        <option value="rejected" @selected($user->status === 'rejected')>{{ __('common.rejected') }}</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.pharmacy_name_field') }}</label>
                    <input type="text" name="pharmacy_name" value="{{ old('pharmacy_name', $user->pharmacy_name) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.contact_numbers') }}</label>
                    <input type="text" name="contact_numbers" value="{{ old('contact_numbers', $user->contact_numbers) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.address_field') }}</label>
                    <input type="text" name="address" value="{{ old('address', $user->address) }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.new_password') }} <span class="text-gray-400 font-normal">(leave blank to keep current)</span></label>
                    <input type="password" name="password" minlength="6" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>

            <div class="flex gap-3">
                <button class="bg-brand-600 text-white rounded-lg px-6 py-2.5 text-sm font-bold hover:bg-brand-700">{{ __('common.save') }}</button>
                <a href="{{ route('admin.users') }}" class="bg-white border border-gray-300 rounded-lg px-6 py-2.5 text-sm font-semibold text-gray-700 hover:border-brand-400">{{ __('common.cancel') }}</a>
            </div>
        </form>
    </div>
@endsection
