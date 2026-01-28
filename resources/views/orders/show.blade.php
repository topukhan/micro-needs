<x-frontend.layouts.master>
<div class="max-w-7xl mx-auto px-4 py-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-semibold">Order Details</h1>

        <a href="{{ route('orders.index') }}"
           class="inline-flex items-center gap-2 rounded-md border px-4 py-2 text-sm hover:bg-gray-100">
            <i class="fas fa-arrow-left"></i>
            Back to Orders
        </a>
    </div>

    <!-- Info -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">

        <!-- Order Info -->
        <div class="bg-white rounded-lg shadow">
            <div class="border-b px-5 py-3 font-medium">Order Information</div>
            <div class="p-5 space-y-3 text-sm">
                <div class="flex justify-between"><span class="text-gray-500">Order #</span><strong>{{ $order->order_number }}</strong></div>
                @if($order->transaction_id)
                    <div class="flex justify-between"><span class="text-gray-500">Transaction</span>{{ $order->transaction_id }}</div>
                @endif
                <div class="flex justify-between"><span>Status</span>{{ $order->order_status_label }}</div>
                <div class="flex justify-between"><span>Payment</span>{{ $order->payment_status_label }}</div>
                <div class="flex justify-between"><span>Method</span>{{ ucfirst($order->payment_method) }}</div>
                <div class="flex justify-between"><span>Created</span>{{ $order->created_at->format('M j, Y g:i A') }}</div>
            </div>
        </div>

        <!-- Customer -->
        <div class="bg-white rounded-lg shadow">
            <div class="border-b px-5 py-3 font-medium">Customer Information</div>
            <div class="p-5 space-y-3 text-sm">
                <div>{{ $order->customer_name }}</div>
                <div>{{ $order->customer_email }}</div>
                <div>{{ $order->customer_phone }}</div>
                <div>{{ $order->customer_address }}</div>
            </div>
        </div>
    </div>

    <!-- Items -->
    <div class="bg-white rounded-lg shadow mb-6">
        <div class="border-b px-5 py-3 font-medium">Order Items</div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-2 text-left">Product</th>
                    <th class="px-4 py-2">Price</th>
                    <th class="px-4 py-2">Qty</th>
                    <th class="px-4 py-2">Subtotal</th>
                </tr>
                </thead>
                <tbody class="divide-y">
                @foreach($order->orderItems as $item)
                    <tr>
                        <td class="px-4 py-2">{{ $item->product_name }}</td>
                        <td class="px-4 py-2">৳{{ number_format($item->product_price,2) }}</td>
                        <td class="px-4 py-2">{{ $item->quantity }}</td>
                        <td class="px-4 py-2 font-medium">৳{{ number_format($item->subtotal,2) }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Summary + Actions -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <div class="bg-white rounded-lg shadow p-5">
            <div class="flex justify-between mb-2">
                <span>Subtotal</span>
                <span>৳{{ number_format($order->subtotal,2) }}</span>
            </div>
            <div class="flex justify-between mb-2">
                <span>Shipping</span>
                <span>৳{{ number_format($order->shipping_cost,2) }}</span>
            </div>
            <hr>
            <div class="flex justify-between text-lg font-semibold text-blue-600">
                <span>Total</span>
                <span>৳{{ number_format($order->total_amount,2) }}</span>
            </div>
        </div>

        <div class="bg-white rounded-lg shadow p-5 space-y-3">
            @if($order->payment_status === \App\Enums\PaymentStatus::TO_PAY->value && $order->payment_method === 'online')
                <form method="POST" action="{{ route('orders.pay', $order->id) }}">
                    @csrf
                    <button class="w-full rounded-md bg-green-600 py-2 text-white hover:bg-green-700">
                        Pay Now
                    </button>
                </form>
            @endif

            <a href="{{ route('orders.create') }}"
               class="block text-center rounded-md border py-2 hover:bg-gray-100">
                Create New Order
            </a>
        </div>

    </div>
</div>
</x-frontend.layouts.master>
