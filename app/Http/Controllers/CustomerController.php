<?php

namespace App\Http\Controllers;

use App\Http\Notify;
use App\Models\Complaint;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSearch;
use App\Models\Review;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function dashboard()
    {
        $customer = auth()->user();

        $recentOrders = $customer->ordersAsCustomer()->with(['product', 'pharmacy'])->latest()->take(5)->get();
        $recentSearches = ProductSearch::where('user_id', $customer->id)->latest()->take(10)->get();
        $recentPharmacies = $customer->ordersAsCustomer()->with('pharmacy')->latest()->take(5)->get()->map->pharmacy;

        $stats = [
            'orders' => $customer->ordersAsCustomer()->count(),
            'delivered' => $customer->ordersAsCustomer()->where('status', 'delivered')->count(),
            'pending' => $customer->ordersAsCustomer()->where('status', 'requested')->count(),
            'reviews' => $customer->reviews()->count(),
        ];

        $availableProducts = Product::with('owner')
            ->where('is_out_of_stock', false)
            ->where('quantity', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        return view('customer.dashboard', compact('recentOrders', 'recentSearches', 'recentPharmacies', 'stats', 'availableProducts'));
    }

    public function orders()
    {
        $orders = auth()->user()->ordersAsCustomer()->with(['product', 'pharmacy'])->latest()->paginate(15);

        return view('customer.orders', compact('orders'));
    }

    public function placeOrder(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'usage_instructions' => ['nullable', 'string', 'max:2000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $product = Product::findOrFail($request->product_id);

        if (! $product->isAvailable()) {
            return back()->withErrors(['msg' => 'This product is currently out of stock.']);
        }

        if ($request->quantity > $product->quantity) {
            return back()->withErrors(['msg' => "Only {$product->quantity} units available."]);
        }

        $order = Order::create([
            'order_number' => 'ORD-'.now()->format('Ymd').'-'.strtoupper(uniqid()),
            'customer_id' => auth()->id(),
            'product_id' => $product->id,
            'pharmacy_id' => $product->owner_id,
            'quantity' => $request->quantity,
            'usage_instructions' => $request->usage_instructions,
            'notes' => $request->notes,
        ]);

        $product->decrement('quantity', $request->quantity);

        Notify::toAdmins('order', 'New order requested', "Order {$order->order_number} was placed by ".auth()->user()->name, route('admin.orders'));
        Notify::send($product->owner_id, 'order', 'New order request', "You have a new order {$order->order_number} for {$product->name}.", route('owner.orders'));
        Notify::send($order->customer_id, 'order', 'Order placed', "Your order {$order->order_number} for {$product->name} has been received.", route('customer.orders'));

        return redirect()->route('customer.orders')->with('success', "Order {$order->order_number} placed successfully.");
    }

    public function complaints()
    {
        $complaints = auth()->user()->complaints()->with('pharmacy')->latest()->paginate(15);

        return view('customer.complaints', compact('complaints'));
    }

    public function storeComplaint(Request $request)
    {
        $request->validate([
            'pharmacy_id' => ['required', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $complaint = Complaint::create([
            'customer_id' => auth()->id(),
            'pharmacy_id' => $request->pharmacy_id,
            'subject' => $request->subject,
            'message' => $request->message,
        ]);

        Notify::send($request->pharmacy_id, 'complaint', 'New complaint filed', "A customer filed a complaint: {$request->subject}", route('owner.complaints'));
        Notify::toAdmins('complaint', 'New complaint filed', "Complaint #{$complaint->id} about {$request->subject}", route('admin.complaints'));

        return redirect()->route('customer.complaints')->with('success', 'Complaint filed successfully. It has been forwarded to the pharmacy and the administrator.');
    }

    public function storeReview(Request $request)
    {
        $request->validate([
            'pharmacy_id' => ['required', 'exists:users,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        Review::updateOrCreate(
            [
                'customer_id' => auth()->id(),
                'pharmacy_id' => $request->pharmacy_id,
            ],
            [
                'rating' => $request->rating,
                'comment' => $request->comment,
            ]
        );

        return back()->with('success', 'Thank you! Your review has been published.');
    }
}
