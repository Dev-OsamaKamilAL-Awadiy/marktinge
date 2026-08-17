<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductSearch;
use App\Models\Review;
use App\Models\User;
use App\Models\Visit;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pharmacies = User::where('role', 'owner')
            ->where('status', 'approved')
            ->withCount('products')
            ->latest()
            ->take(6)
            ->get();

        $recentProducts = Product::with('owner')
            ->where('is_out_of_stock', false)
            ->where('quantity', '>', 0)
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('pharmacies', 'recentProducts'));
    }

    public function pharmacies()
    {
        $pharmacies = User::where('role', 'owner')
            ->where('status', 'approved')
            ->withCount('products')
            ->orderBy('pharmacy_name')
            ->get();

        return view('pharmacies.index', compact('pharmacies'));
    }

    public function pharmacy(User $pharmacy)
    {
        if (! $pharmacy->isOwner() || $pharmacy->status !== 'approved') {
            abort(404);
        }

        Visit::create([
            'pharmacy_id' => $pharmacy->id,
            'user_id' => auth()->id(),
            'ip_address' => request()->ip(),
        ]);

        $products = $pharmacy->products()->orderBy('name')->get();
        $reviews = Review::with('customer')->where('pharmacy_id', $pharmacy->id)->latest()->get();

        return view('pharmacies.show', compact('pharmacy', 'products', 'reviews'));
    }

    public function search(Request $request)
    {
        $query = trim($request->input('q', ''));

        if ($query === '') {
            return redirect()->route('home');
        }

        if (auth()->check()) {
            ProductSearch::create([
                'term' => $query,
                'user_id' => auth()->id(),
            ]);
        }

        $pharmacies = collect();
        $products = collect();
        $matchedPharmacy = null;

        // Exact pharmacy match first
        $matchedPharmacy = User::where('role', 'owner')
            ->where('status', 'approved')
            ->where('pharmacy_name', 'like', "%{$query}%")
            ->first();

        if ($matchedPharmacy) {
            return redirect()->route('pharmacies.show', $matchedPharmacy);
        }

        $pharmacies = User::where('role', 'owner')
            ->where('status', 'approved')
            ->where('pharmacy_name', 'like', "%{$query}%")
            ->orWhere('name', 'like', "%{$query}%")
            ->withCount('products')
            ->get();

        $products = Product::with('owner')
            ->where('name', 'like', "%{$query}%")
            ->orWhere('category', 'like', "%{$query}%")
            ->get()
            ->filter(fn ($p) => $p->isAvailable())
            ->values();

        $resultCount = $products->count() + $pharmacies->count();

        return view('search', compact('query', 'pharmacies', 'products', 'resultCount'));
    }
}
