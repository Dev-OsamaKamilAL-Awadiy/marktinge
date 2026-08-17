<?php

namespace App\Http\Controllers;

use App\Http\Notify;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $login = $credentials['login'];
        $user = User::where('username', $login)
            ->orWhere('phone', $login)
            ->orWhere('email', $login)
            ->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors(['login' => 'Invalid username, phone number or password.'])->withInput();
        }

        if ($user->isOwner() && $user->status === 'pending') {
            return back()->withErrors(['login' => 'Your account is still awaiting admin approval.'])->withInput();
        }

        if ($user->isOwner() && $user->status === 'rejected') {
            return back()->withErrors(['login' => 'Your account has been rejected. Please contact the administrator.'])->withInput();
        }

        Auth::login($user, $request->boolean('remember'));

        $user->update(['last_login_at' => now()]);

        if ($user->isAdmin()) {
            Notify::send($user->id, 'login', 'Admin login', 'You signed in to the control panel.');
        } else {
            Notify::toAdmins('login', 'User login', "{$user->name} just logged in to the system.");
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    public function showRegister()
    {
        return view('auth.register-role');
    }

    public function showOwnerRegister()
    {
        return view('auth.register-owner');
    }

    public function registerOwner(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'pharmacy_name' => ['required', 'string', 'max:255'],
            'contact_numbers' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'size:9', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'address' => ['nullable', 'string', 'max:255'],
            'cr_file' => ['required', 'image', 'max:5120'],
            'cr_photo' => ['required', 'image', 'max:5120'],
            'id_file' => ['required', 'image', 'max:5120'],
            'id_photo' => ['required', 'image', 'max:5120'],
        ], [
            'phone.size' => 'Please enter the number correctly.',
        ]);

        $data['cr_file'] = $request->file('cr_file')->store('verification', 'public');
        $data['cr_photo'] = $request->file('cr_photo')->store('verification', 'public');
        $data['id_file'] = $request->file('id_file')->store('verification', 'public');
        $data['id_photo'] = $request->file('id_photo')->store('verification', 'public');
        $data['role'] = 'owner';
        $data['status'] = 'pending';
        $data['password'] = $data['password'];

        $user = User::create($data);

        Notify::toAdmins('owner-registration', 'New pharmacy owner registration', "{$user->name} ({$user->pharmacy_name}) registered and is awaiting approval.", route('admin.users'));

        return view('auth.pending');
    }

    public function showCustomerRegister()
    {
        return view('auth.register-customer');
    }

    public function registerCustomer(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'size:9', 'unique:users,phone'],
            'address' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'phone.size' => 'Please enter the number correctly.',
        ]);

        $data['role'] = 'customer';
        $data['status'] = 'approved';

        $user = User::create($data);

        Notify::toAdmins('customer-registration', 'New customer registration', "{$user->name} registered as a customer.");

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('customer.dashboard');
    }
}
