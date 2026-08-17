<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function redirect()
    {
        $user = auth()->user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'owner' => redirect()->route('owner.dashboard'),
            default => redirect()->route('customer.dashboard'),
        };
    }
}
