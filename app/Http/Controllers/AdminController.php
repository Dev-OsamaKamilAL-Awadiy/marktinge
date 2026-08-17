<?php

namespace App\Http\Controllers;

use App\Http\Notify;
use App\Models\Complaint;
use App\Models\Order;
use App\Models\ProductSearch;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard()
    {
        $users = User::count();
        $owners = User::where('role', 'owner')->count();
        $customers = User::where('role', 'customer')->count();
        $pending = User::where('role', 'owner')->where('status', 'pending')->count();
        $orders = Order::count();
        $complaints = Complaint::where('status', 'open')->count();
        $visitsThisMonth = Visit::whereMonth('created_at', now()->month)->count();
        $searchesThisMonth = ProductSearch::whereMonth('created_at', now()->month)->count();

        $online = User::whereIn('id', function ($q) {
            $q->select('user_id')->from('sessions')->whereNotNull('user_id')->distinct();
        })->count();

        $monthlyVisitors = Visit::whereMonth('created_at', now()->month)->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')->orderBy('day')->get();
        $monthlyOrders = Order::whereMonth('created_at', now()->month)->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->groupBy('day')->orderBy('day')->get();

        $topProducts = Order::with('product')
            ->selectRaw('product_id, SUM(quantity) as total_qty')
            ->groupBy('product_id')->orderByDesc('total_qty')->take(5)->get();

        $topSearches = ProductSearch::selectRaw('term, COUNT(*) as total')
            ->groupBy('term')->orderByDesc('total')->take(5)->get();

        return view('admin.dashboard', compact(
            'users', 'owners', 'customers', 'pending', 'orders', 'complaints',
            'visitsThisMonth', 'searchesThisMonth', 'online', 'monthlyVisitors', 'monthlyOrders',
            'topProducts', 'topSearches'
        ));
    }

    public function users(Request $request)
    {
        $query = User::query()->where('role', '!=', 'admin');

        if ($request->filled('role') && in_array($request->role, ['owner', 'customer'])) {
            $query->where('role', $request->role);
        }

        if ($request->filled('status') && in_array($request->status, ['pending', 'approved', 'rejected'])) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(fn ($q) => $q->where('name', 'like', "%{$request->search}%")
                ->orWhere('phone', 'like', "%{$request->search}%")
                ->orWhere('pharmacy_name', 'like', "%{$request->search}%"));
        }

        $users = $query->latest()->paginate(15)->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function createUser()
    {
        return view('admin.users.create');
    }

    public function storeUser(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'in:owner,customer'],
            'phone' => ['required', 'string', 'size:9', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6'],
            'pharmacy_name' => ['nullable', 'required_if:role,owner', 'string', 'max:255'],
            'contact_numbers' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
        ], [
            'phone.size' => 'Please enter the number correctly.',
        ]);

        $data['status'] = 'approved';

        $user = User::create($data);

        Notify::send($user->id, 'account-created', 'Account created', 'Your account has been created by the administrator. You can now log in.');

        return redirect()->route('admin.users')->with('success', "User {$user->name} created successfully.");
    }

    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'size:9', 'unique:users,phone,'.$user->id],
            'role' => ['required', 'in:owner,customer'],
            'status' => ['required', 'in:pending,approved,rejected'],
            'pharmacy_name' => ['nullable', 'string', 'max:255'],
            'contact_numbers' => ['nullable', 'string', 'max:255'],
            'address' => ['nullable', 'string', 'max:255'],
        ], [
            'phone.size' => 'Please enter the number correctly.',
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => ['string', 'min:6']]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function approveUser(User $user)
    {
        if (! $user->isOwner()) {
            return back()->withErrors(['msg' => 'Only pharmacy owners need approval.']);
        }

        $user->update(['status' => 'approved']);

        Notify::send($user->id, 'approval', 'Account approved', 'Congratulations! Your pharmacy account has been approved. You can now log in and manage your pharmacy.', route('login'));

        return back()->with('success', "{$user->pharmacy_name} has been approved.");
    }

    public function rejectUser(User $user)
    {
        if (! $user->isOwner()) {
            return back()->withErrors(['msg' => 'Only pharmacy owners need approval.']);
        }

        $user->update(['status' => 'rejected']);

        Notify::send($user->id, 'approval', 'Account rejected', 'Unfortunately your pharmacy account was rejected. Please contact the administrator.', route('login'));

        return back()->with('success', "{$user->pharmacy_name} has been rejected.");
    }

    public function destroyUser(User $user)
    {
        $user->delete();

        return back()->with('success', 'User deleted successfully.');
    }

    public function orders(Request $request)
    {
        $orders = Order::with(['customer', 'product', 'pharmacy']);

        if ($request->filled('status')) {
            $orders->where('status', $request->status);
        }

        $orders = $orders->latest()->paginate(15)->withQueryString();

        return view('admin.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        $request->validate(['status' => ['required', 'in:requested,confirmed,preparing,delivered,cancelled']]);

        $order->update(['status' => $request->status]);

        Notify::send($order->customer_id, 'order', 'Order status updated', "Your order {$order->order_number} is now {$request->status}.", route('customer.orders'));
        Notify::send($order->pharmacy_id, 'order', 'Order status updated', "Order {$order->order_number} is now {$request->status}.", route('owner.orders'));

        return back()->with('success', "Order {$order->order_number} status updated to {$request->status}.");
    }

    public function complaints()
    {
        $complaints = Complaint::with(['customer', 'pharmacy'])->latest()->paginate(15);

        return view('admin.complaints', compact('complaints'));
    }

    public function resolveComplaint(Request $request, Complaint $complaint)
    {
        $request->validate(['response' => ['nullable', 'string', 'max:1000']]);

        $complaint->update([
            'status' => 'resolved',
            'response' => $request->response,
        ]);

        Notify::send($complaint->customer_id, 'complaint', 'Complaint resolved', "Your complaint about {$complaint->pharmacy->pharmacy_name} has been resolved.", route('customer.complaints'));
        Notify::send($complaint->pharmacy_id, 'complaint', 'Complaint resolved', "Complaint #{$complaint->id} about your pharmacy has been resolved.");

        return back()->with('success', 'Complaint marked as resolved.');
    }

    public function reports(Request $request)
    {
        $month = $request->input('month', now()->format('Y-m'));

        $orders = Order::whereYear('created_at', substr($month, 0, 4))->whereMonth('created_at', substr($month, 5, 2));
        $totalOrders = (clone $orders)->count();
        $delivered = (clone $orders)->where('status', 'delivered')->count();
        $revenue = (clone $orders)->where('status', '!=', 'cancelled')->with('product')->get()->sum(fn ($o) => $o->quantity * $o->product->price);
        $visits = Visit::whereYear('created_at', substr($month, 0, 4))->whereMonth('created_at', substr($month, 5, 2))->count();
        $newUsers = User::whereYear('created_at', substr($month, 0, 4))->whereMonth('created_at', substr($month, 5, 2))->count();

        $byPharmacy = Order::with('pharmacy')
            ->whereYear('created_at', substr($month, 0, 4))->whereMonth('created_at', substr($month, 5, 2))
            ->selectRaw('pharmacy_id, COUNT(*) as orders_count, SUM(quantity) as units_sold')
            ->groupBy('pharmacy_id')->orderByDesc('orders_count')->get();

        return view('admin.reports', compact('month', 'totalOrders', 'delivered', 'revenue', 'visits', 'newUsers', 'byPharmacy'));
    }
}
