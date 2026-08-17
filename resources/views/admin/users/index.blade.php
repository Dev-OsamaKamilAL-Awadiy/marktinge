@extends('layouts.app')

@section('title', __('admin.title_users'))

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">{{ __('admin.user_management') }}</h1>
            <p class="text-sm text-gray-500 mt-1">{{ __('admin.user_management_desc') }}</p>
        </div>
        <a href="{{ route('admin.users.create') }}" class="bg-brand-600 text-white rounded-lg px-4 py-2 text-sm font-semibold hover:bg-brand-700 w-fit">+ {{ __('admin.add_user') }}</a>
    </div>

    <form method="GET" action="{{ route('admin.users') }}" class="flex flex-wrap gap-3 mb-5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('admin.search_placeholder') }}"
               class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none w-64">
        <select name="role" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            <option value="">{{ __('common.all_roles') }}</option>
            <option value="owner" @selected(request('role') === 'owner')>Pharmacy Owner</option>
            <option value="customer" @selected(request('role') === 'customer')>Customer</option>
        </select>
        <select name="status" class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-brand-500 outline-none">
            <option value="">{{ __('common.all_statuses') }}</option>
            <option value="pending" @selected(request('status') === 'pending')>{{ __('common.pending') }}</option>
            <option value="approved" @selected(request('status') === 'approved')>{{ __('common.approved') }}</option>
            <option value="rejected" @selected(request('status') === 'rejected')>{{ __('common.rejected') }}</option>
        </select>
        <button class="bg-gray-900 text-white rounded-lg px-4 py-2 text-sm font-semibold">{{ __('common.filter') }}</button>
    </form>

    <div class="bg-white border border-gray-200 rounded-xl overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs text-gray-400 border-b border-gray-200 uppercase">
                    <th class="px-4 py-3">{{ __('admin.table_user') }}</th>
                    <th class="px-4 py-3">{{ __('admin.table_role') }}</th>
                    <th class="px-4 py-3">{{ __('admin.table_phone') }}</th>
                    <th class="px-4 py-3">{{ __('admin.table_pharmacy') }}</th>
                    <th class="px-4 py-3">{{ __('admin.table_status') }}</th>
                    <th class="px-4 py-3">{{ __('admin.table_joined') }}</th>
                    <th class="px-4 py-3 text-right">{{ __('admin.table_actions') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $user->name }}</td>
                        <td class="px-4 py-3">
                            <span class="text-xs rounded-full px-2.5 py-1 {{ $user->role === 'owner' ? 'bg-brand-50 text-brand-700' : 'bg-blue-50 text-blue-700' }}">
                                {{ $user->role === 'owner' ? 'Owner' : 'Customer' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-gray-600">{{ $user->phone }}</td>
                        <td class="px-4 py-3 text-gray-600">{{ $user->pharmacy_name ?? '—' }}</td>
                        <td class="px-4 py-3">
                            @php
                                $badge = match($user->status) { 'pending' => 'bg-amber-50 text-amber-700', 'approved' => 'bg-green-50 text-green-700', default => 'bg-red-50 text-red-700' };
                            @endphp
                            <span class="text-xs rounded-full px-2.5 py-1 capitalize {{ $badge }}">{{ __('common.' . $user->status) }}</span>
                        </td>
                        <td class="px-4 py-3 text-gray-400">{{ $user->created_at->format('M d, Y') }}</td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end items-center gap-1.5">
                                @if($user->isOwner())
                                    <a href="{{ route('admin.users.edit', $user) }}" class="text-brand-600 hover:underline text-xs font-semibold" title="{{ __('admin.view_documents') }}">📄 {{ __('common.view') }}</a>
                                    @if($user->status === 'pending')
                                        <form method="POST" action="{{ route('admin.users.approve', $user) }}">
                                            @csrf
                                            <button class="text-green-600 hover:underline text-xs font-semibold">{{ __('common.approve') }}</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.reject', $user) }}">
                                            @csrf
                                            <button class="text-red-600 hover:underline text-xs font-semibold">{{ __('common.reject') }}</button>
                                        </form>
                                    @endif
                                @endif
                                <a href="{{ route('admin.users.edit', $user) }}" class="text-gray-500 hover:text-gray-800 text-xs">✏️ {{ __('common.edit') }}</a>
                                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('{{ __('admin.confirm_delete_user') }}')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="text-red-500 hover:text-red-700 text-xs">🗑️</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-gray-400">{{ __('admin.no_users_found') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-5">{{ $users->links() }}</div>
@endsection
