<?php

namespace App\Http\Controllers;

use App\Http\Notify;
use App\Models\Complaint;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSearch;
use App\Models\Visit;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    public function dashboard()
    {
        $owner = auth()->user();
        $products = $owner->products()->count();
        $inStock = $owner->products()->where('is_out_of_stock', false)->where('quantity', '>', 0)->count();
        $orders = Order::where('pharmacy_id', $owner->id)->count();
        $pendingOrders = Order::where('pharmacy_id', $owner->id)->where('status', 'requested')->count();
        $visits = Visit::where('pharmacy_id', $owner->id)->count();
        $thisMonthVisits = Visit::where('pharmacy_id', $owner->id)->whereMonth('created_at', now()->month)->count();
        $complaints = Complaint::where('pharmacy_id', $owner->id)->where('status', 'open')->count();
        $rating = $owner->averageRating();
        $reviewsCount = $owner->receivedReviews()->count();

        $recentOrders = Order::with(['customer', 'product'])->where('pharmacy_id', $owner->id)->latest()->take(8)->get();

        $monthlySales = Order::where('pharmacy_id', $owner->id)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->whereMonth('created_at', now()->month)
            ->groupBy('day')->orderBy('day')->get();

        return view('owner.dashboard', compact(
            'products', 'inStock', 'orders', 'pendingOrders', 'visits', 'thisMonthVisits',
            'complaints', 'rating', 'reviewsCount', 'recentOrders', 'monthlySales'
        ));
    }

    public function products()
    {
        $products = auth()->user()->products()->withCount('orders')->latest()->paginate(15);

        return view('owner.products.index', compact('products'));
    }

    public function createProduct()
    {
        return view('owner.products.create');
    }

    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        $data['owner_id'] = auth()->id();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        Product::create($data);

        return redirect()->route('owner.products')->with('success', 'Product added successfully.');
    }

    public function editProduct(Product $product)
    {
        $this->authorizeProduct($product);

        return view('owner.products.edit', compact('product'));
    }

    public function updateProduct(Request $request, Product $product)
    {
        $this->authorizeProduct($product);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'numeric', 'min:0'],
            'quantity' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        return redirect()->route('owner.products')->with('success', 'Product updated successfully.');
    }

    public function destroyProduct(Product $product)
    {
        $this->authorizeProduct($product);
        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }

    public function toggleStock(Product $product)
    {
        $this->authorizeProduct($product);
        $product->update(['is_out_of_stock' => ! $product->is_out_of_stock]);

        return back()->with('success', $product->is_out_of_stock ? 'Product marked as out of stock.' : 'Product marked as available again.');
    }

    public function analytics()
    {
        $owner = auth()->user();

        $totalVisits = Visit::where('pharmacy_id', $owner->id)->count();
        $visitsByDay = Visit::where('pharmacy_id', $owner->id)
            ->selectRaw('DATE(created_at) as day, COUNT(*) as total')
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->groupBy('day')->orderBy('day')->get();

        $topSearches = ProductSearch::selectRaw('term, COUNT(*) as total')
            ->groupBy('term')->orderByDesc('total')->take(8)->get();

        $topProducts = Order::where('pharmacy_id', $owner->id)
            ->with('product')
            ->selectRaw('product_id, SUM(quantity) as total_qty, COUNT(*) as order_count')
            ->groupBy('product_id')->orderByDesc('total_qty')->take(8)->get();

        $salesByMonth = Order::where('pharmacy_id', $owner->id)
            ->where('status', '!=', 'cancelled')
            ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as month, SUM(quantity) as total_qty, COUNT(*) as order_count")
            ->groupBy('month')->orderBy('month')->get();

        $demandByCategory = Product::where('owner_id', $owner->id)
            ->where('category', '!=', null)
            ->selectRaw('category, SUM(quantity) as total_qty')
            ->groupBy('category')->orderByDesc('total_qty')->get();

        return view('owner.analytics', compact(
            'totalVisits', 'visitsByDay', 'topSearches', 'topProducts', 'salesByMonth', 'demandByCategory'
        ));
    }

    public function reports(Request $request)
    {
        $owner = auth()->user();
        $month = $request->input('month', now()->format('Y-m'));

        $orders = Order::where('pharmacy_id', $owner->id)
            ->whereYear('created_at', substr($month, 0, 4))
            ->whereMonth('created_at', substr($month, 5, 2));

        $totalOrders = (clone $orders)->count();
        $unitsSold = (clone $orders)->where('status', '!=', 'cancelled')->sum('quantity');
        $revenue = (clone $orders)->where('status', '!=', 'cancelled')->with('product')->get()->sum(fn ($o) => $o->quantity * $o->product->price);
        $visitors = Visit::where('pharmacy_id', $owner->id)
            ->whereYear('created_at', substr($month, 0, 4))
            ->whereMonth('created_at', substr($month, 5, 2))->count();
        $complaintsCount = Complaint::where('pharmacy_id', $owner->id)
            ->whereYear('created_at', substr($month, 0, 4))
            ->whereMonth('created_at', substr($month, 5, 2))->count();

        $ordersList = $orders->with(['customer', 'product'])->latest()->take(20)->get();

        return view('owner.reports', compact(
            'month', 'totalOrders', 'unitsSold', 'revenue', 'visitors', 'complaintsCount', 'ordersList'
        ));
    }

    public function orders()
    {
        $orders = Order::with(['customer', 'product'])
            ->where('pharmacy_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('owner.orders', compact('orders'));
    }

    public function updateOrderStatus(Request $request, Order $order)
    {
        if ($order->pharmacy_id !== auth()->id()) {
            abort(403);
        }

        $request->validate(['status' => ['required', 'in:requested,confirmed,preparing,delivered,cancelled']]);

        $order->update(['status' => $request->status]);

        Notify::send($order->customer_id, 'order', 'Order status updated', "Your order {$order->order_number} is now {$request->status}.", route('customer.orders'));

        return back()->with('success', "Order status updated to {$request->status}.");
    }

    public function complaints()
    {
        $complaints = Complaint::with('customer')->where('pharmacy_id', auth()->id())->latest()->paginate(15);

        return view('owner.complaints', compact('complaints'));
    }

    protected function authorizeProduct(Product $product)
    {
        abort_unless($product->owner_id === auth()->id(), 403);
    }
}
