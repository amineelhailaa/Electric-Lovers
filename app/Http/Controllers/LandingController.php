<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $product = Product::active()->orderBy('sort_order')->first();

        return view('landing.index', compact('product'));
    }

    public function menu()
    {
        $products = Product::active()->orderBy('sort_order')->get();

        return view('landing.menu', compact('products'));
    }

    public function store(Request $request)
    {
        $product = Product::findOrFail($request->product_id);

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'full_name' => 'required|string|max:200',
            'phone' => 'required|string|min:8|max:20',
            'address' => 'required|string|max:500',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $quantity = (int) $validated['quantity'];
        $unitPrice = $product->price;
        
        $totalPrice = $unitPrice * $quantity;
        if (is_array($product->volume_prices) && isset($product->volume_prices[(string)$quantity])) {
            $totalPrice = $product->volume_prices[(string)$quantity];
        }

        $nameParts = explode(' ', trim($validated['full_name']), 2);
        $firstName = $nameParts[0];
        $lastName = $nameParts[1] ?? '.';

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'product_id' => $product->id,
            'user_id' => auth()->id(), // null if guest
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'quantity' => $quantity,
            'unit_price' => $unitPrice,
            'total_price' => $totalPrice,
            'currency' => $product->currency,
            'status' => Order::STATUS_PENDING,
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'order_number' => $order->order_number,
                'total' => $totalPrice,
                'currency' => $product->currency,
            ]);
        }

        return redirect()->route('landing')->with('order_success', [
            'order_number' => $order->order_number,
            'first_name' => $order->first_name,
            'phone' => $order->phone,
            'quantity' => $order->quantity,
            'total' => $totalPrice,
            'currency' => $product->currency,
        ]);
    }
}
