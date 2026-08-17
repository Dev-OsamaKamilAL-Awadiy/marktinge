@extends('layouts.app')

@section('title', __('admin.title_add_user'))

@section('content')
    <div class="max-w-2xl mx-auto">
        <h1 class="text-2xl font-bold text-gray-900 mb-6">{{ __('admin.add_new_user') }}</h1>

        <form method="POST" action="{{ route('admin.users.store') }}" class="bg-white border border-gray-200 rounded-2xl p-6 space-y-4 shadow-sm">
            @csrf

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.full_name') }} *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.phone_digits') }} *</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.role_label') }} *</label>
                    <select name="role" id="role" required class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                        <option value="customer">Customer</option>
                        <option value="owner">Pharmacy Owner</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.password_label') }} *</label>
                    <input type="text" name="password" required minlength="6" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div id="pharmacy-field">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.pharmacy_name_field') }}</label>
                    <input type="text" name="pharmacy_name" value="{{ old('pharmacy_name') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.contact_numbers') }}</label>
                    <input type="text" name="contact_numbers" value="{{ old('contact_numbers') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('admin.address_field') }}</label>
                    <input type="text" name="address" value="{{ old('address') }}" class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
                </div>
            </div>

            <button class="w-full bg-brand-600 text-white rounded-lg py-3 text-sm font-bold hover:bg-brand-700">{{ __('admin.create_user') }}</button>
        </form>
    </div>
@endsection

@section('scripts')
<script>
    const role = document.getElementById('role');
    const field = document.getElementById('pharmacy-field');
    function sync() { field.style.display = role.value === 'owner' ? 'block' : 'none'; }
    role.addEventListener('change', sync);
    sync();
</script>
@endsection
