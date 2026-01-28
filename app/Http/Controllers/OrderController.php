<?php

namespace App\Http\Controllers;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\PaymentGateway\SslCommerzPaymentController;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with('orderItems.product')->latest();

        if ($request->filled('order_status')) {
            $query->where('order_status', $request->order_status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $products = Product::where('availabilityStatus', '!=', 'out of stock')->take(8)->get();

        return view('orders.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'products' => 'required|array|min:1',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'payment_method' => 'required|in:cod,online',
            'shipping_cost' => 'required|numeric|min:0',
        ]);

        try {
            DB::beginTransaction();

            // Calculate subtotal FIRST before creating order
            $subtotal = 0;
            foreach ($request->products as $productData) {
                $product = Product::findOrFail($productData['id']);
                $itemSubtotal = $product->price * $productData['quantity'];
                $subtotal += $itemSubtotal;
            }

            $totalAmount = $subtotal + $request->shipping_cost;

            // Create order with all calculated values
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'customer_address' => $request->customer_address,
                'shipping_cost' => $request->shipping_cost,
                'subtotal' => $subtotal,
                'total_amount' => $totalAmount,
                'payment_method' => $request->payment_method,
                'order_status' => OrderStatus::PENDING,
                'payment_status' => $request->payment_method === 'cod' ? PaymentStatus::TO_PAY : PaymentStatus::TO_PAY,
            ]);

            // Create order items
            foreach ($request->products as $productData) {
                $product = Product::findOrFail($productData['id']);
                $itemSubtotal = $product->price * $productData['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'product_price' => $product->price,
                    'quantity' => $productData['quantity'],
                    'subtotal' => $itemSubtotal,
                ]);
            }

            DB::commit();

            if ($request->payment_method === 'online') {
                $sslController = new SslCommerzPaymentController;
                
                // For AJAX request, return payment URL
                if ($request->ajax() || $request->wantsJson()) {
                    $paymentUrl = $sslController->getPaymentUrl($order);
                    return response()->json([
                        'success' => true,
                        'message' => 'Order placed successfully! Redirecting to payment...',
                        'redirect_url' => $paymentUrl,
                        'order_id' => $order->id,
                    ]);
                }
                
                return $sslController->processOrderPayment($order);
            }

            // For AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Order placed successfully!',
                    'redirect_url' => route('orders.show', $order->id),
                    'order_id' => $order->id,
                ]);
            }

            return redirect()->route('orders.show', $order->id)
                ->with('success', 'Order placed successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Order creation failed: '.$e->getMessage());

            // For AJAX request
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create order. Please try again.',
                    'error' => $e->getMessage(),
                ], 500);
            }

            return back()->withInput()->with('error', 'Failed to create order. Please try again.');
        }
    }

    public function show(Order $order)
    {
        $order->load('orderItems.product');

        return view('orders.show', compact('order'));
    }

    public function payOrder(Order $order)
    {
        if ($order->payment_status !== PaymentStatus::TO_PAY->value) {
            return back()->with('error', 'This order cannot be paid for.');
        }

        $sslController = new SslCommerzPaymentController;

        return $sslController->processOrderPayment($order);
    }

    public function searchProducts(Request $request)
    {
        $search = $request->get('q');
        $products = Product::where('availabilityStatus', '!=', 'out of stock')
            ->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            })
            ->take(8)
            ->get();

        return response()->json($products);
    }
}
