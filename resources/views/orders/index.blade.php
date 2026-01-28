<x-frontend.layouts.master>
    <div class="max-w-7xl mx-auto px-4 py-6">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Orders</h1>

            <a href="{{ route('orders.create') }}"
               class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                <i class="fas fa-plus"></i>
                Create Order
            </a>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow mb-6">
            <form method="GET" action="{{ route('orders.index') }}" class="p-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Order Status
                        </label>
                        <select name="order_status"
                                class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">All Statuses</option>
                            @foreach(\App\Enums\OrderStatus::getOptions() as $value => $label)
                                <option value="{{ $value }}" {{ request('order_status') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Payment Status
                        </label>
                        <select name="payment_status"
                                class="w-full rounded-md border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">All Payment Statuses</option>
                            @foreach(\App\Enums\PaymentStatus::getOptions() as $value => $label)
                                <option value="{{ $value }}" {{ request('payment_status') == $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="inline-flex items-center gap-1 rounded-md border border-blue-600 px-4 py-2 text-sm font-medium text-blue-600 hover:bg-blue-50">
                            <i class="fas fa-filter"></i>
                            Filter
                        </button>

                        <a href="{{ route('orders.index') }}"
                           class="inline-flex items-center gap-1 rounded-md border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-100">
                            <i class="fas fa-times"></i>
                            Clear
                        </a>
                    </div>

                </div>
            </form>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-lg shadow">
            @if($orders->count())
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead class="bg-gray-50">
                        <tr class="text-left text-gray-600 font-medium">
                            <th class="px-4 py-3">Order #</th>
                            <th class="px-4 py-3">Customer</th>
                            <th class="px-4 py-3">Total</th>
                            <th class="px-4 py-3">Order Status</th>
                            <th class="px-4 py-3">Payment Status</th>
                            <th class="px-4 py-3">Method</th>
                            <th class="px-4 py-3">Created</th>
                            <th class="px-4 py-3">Actions</th>
                        </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                        @foreach($orders as $order)
                            <tr class="hover:bg-gray-50">

                                <td class="px-4 py-3">
                                    <div class="font-semibold">{{ $order->order_number }}</div>
                                    @if($order->transaction_id)
                                        <div class="text-xs text-gray-500">
                                            Trx: {{ $order->transaction_id }}
                                        </div>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    <div>{{ $order->customer_name }}</div>
                                    <div class="text-xs text-gray-500">
                                        {{ $order->customer_email }}
                                    </div>
                                </td>

                                <td class="px-4 py-3 font-semibold">
                                    ৳{{ number_format($order->total_amount, 2) }}
                                </td>

                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium
                                        bg-{{ $order->order_status_color }}-100
                                        text-{{ $order->order_status_color }}-700">
                                        {{ $order->order_status_label }}
                                    </span>
                                </td>

                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-3 py-1 text-xs font-medium
                                        bg-{{ $order->payment_status_color }}-100
                                        text-{{ $order->payment_status_color }}-700">
                                        {{ $order->payment_status_label }}
                                    </span>
                                </td>

                                <td class="px-4 py-3">
                                    <span class="rounded-md px-2 py-1 text-xs font-medium
                                        {{ $order->payment_method === 'online'
                                            ? 'bg-blue-100 text-blue-700'
                                            : 'bg-gray-100 text-gray-700' }}">
                                        {{ $order->payment_method === 'online' ? 'Online' : 'COD' }}
                                    </span>
                                </td>

                                <td class="px-4 py-3 text-gray-500 text-xs">
                                    {{ $order->created_at->format('M j, Y') }}
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="{{ route('orders.show', $order->id) }}"
                                           class="rounded-md border px-2 py-1 text-gray-600 hover:bg-gray-100"
                                           title="View">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        @if(
                                            $order->payment_status === \App\Enums\PaymentStatus::TO_PAY->value &&
                                            $order->payment_method === 'online'
                                        )
                                            <form method="POST" action="{{ route('orders.pay', $order->id) }}">
                                                @csrf
                                                <button type="submit"
                                                        class="rounded-md bg-green-600 px-3 py-1 text-xs font-medium text-white hover:bg-green-700">
                                                    Pay
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="p-4">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="text-center py-16">
                    <i class="fas fa-shopping-bag text-4xl text-gray-400 mb-4"></i>
                    <h3 class="text-gray-600 font-medium">No orders found</h3>
                    <p class="text-sm text-gray-500 mb-4">
                        No orders match your current filters.
                    </p>

                    <a href="{{ route('orders.create') }}"
                       class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        <i class="fas fa-plus"></i>
                        Create Your First Order
                    </a>
                </div>
            @endif
        </div>

    </div>
</x-frontend.layouts.master>
