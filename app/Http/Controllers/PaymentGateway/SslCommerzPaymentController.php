<?php

namespace App\Http\Controllers\PaymentGateway;

use App\Http\Controllers\Controller;
use App\Library\SslCommerz\SslCommerzNotification;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class SslCommerzPaymentController extends Controller
{
    public function exampleEasyCheckout()
    {
        return view('paymentGateways.sslCommerzs.exampleEasycheckout');
    }

    public function exampleHostedCheckout()
    {
        return view('paymentGateways.sslCommerzs.exampleHosted');
    }

    public function index(Request $request)
    {
        // Here you have to receive all the order data to initate the payment.
        // Let's say, your oder transaction informations are saving in a table called "orders"
        // In "orders" table, order unique identity is "transaction_id". "status" field contain status of the transaction, "amount" is the order amount to be paid and "currency" is for storing Site Currency which will be checked with paid currency.

        $post_data = [];
        $post_data['total_amount'] = $request->input('amount', 10); // You cant not pay less than 10
        $post_data['currency'] = $request->input('currency', 'BDT');
        $post_data['tran_id'] = uniqid(); // tran_id must be unique

        // CUSTOMER INFORMATION
        $post_data['cus_name'] = $request->input('customer_name', 'Customer Name');
        $post_data['cus_email'] = $request->input('customer_email', 'customer@mail.com');
        $post_data['cus_add1'] = $request->input('customer_address', 'Customer Address');
        $post_data['cus_add2'] = '';
        $post_data['cus_city'] = '';
        $post_data['cus_state'] = '';
        $post_data['cus_postcode'] = '';
        $post_data['cus_country'] = 'Bangladesh';
        $post_data['cus_phone'] = $request->input('customer_phone', '8801XXXXXXXXX');
        $post_data['cus_fax'] = '';

        // SHIPMENT INFORMATION
        $post_data['ship_name'] = 'Store Test';
        $post_data['ship_add1'] = 'Dhaka';
        $post_data['ship_add2'] = 'Dhaka';
        $post_data['ship_city'] = 'Dhaka';
        $post_data['ship_state'] = 'Dhaka';
        $post_data['ship_postcode'] = '1000';
        $post_data['ship_phone'] = '';
        $post_data['ship_country'] = 'Bangladesh';

        $post_data['shipping_method'] = 'NO';
        $post_data['product_name'] = $request->input('product_name', 'Computer');
        $post_data['product_category'] = 'Goods';
        $post_data['product_profile'] = 'physical-goods';

        // OPTIONAL PARAMETERS
        $post_data['value_a'] = 'ref001';
        $post_data['value_b'] = 'ref002';
        $post_data['value_c'] = 'ref003';
        $post_data['value_d'] = 'ref004';

        // Before  going to initiate the payment order status need to insert or update as Pending.
        Order::updateOrInsert(
            ['transaction_id' => $post_data['tran_id']],
            [
                'name' => $post_data['cus_name'],
                'email' => $post_data['cus_email'],
                'phone' => $post_data['cus_phone'],
                'amount' => $post_data['total_amount'],
                'status' => 'Pending',
                'address' => $post_data['cus_add1'],
                'currency' => $post_data['currency'],
            ]
        );

        $sslc = new SslCommerzNotification;
        // initiate(Transaction Data , false: Redirect to SSLCOMMERZ gateway/ true: Show all the Payement gateway here )
        $payment_options = $sslc->makePayment($post_data, 'hosted');

        if (! is_array($payment_options)) {
            // Log the error instead of printing directly
            Log::error('SSLCommerz payment initiation failed: '.print_r($payment_options, true));

            return back()->with('error', 'Payment initiation failed. Please try again.');
        }

        return $payment_options;

    }

    public function payViaAjax(Request $request)
    {

        // Here you have to receive all the order data to initate the payment.
        // Lets your oder trnsaction informations are saving in a table called "orders"
        // In orders table order uniq identity is "transaction_id","status" field contain status of the transaction, "amount" is the order amount to be paid and "currency" is for storing Site Currency which will be checked with paid currency.

        $post_data = [];
        $post_data['total_amount'] = $request->input('amount', 10); // You cant not pay less than 10
        $post_data['currency'] = $request->input('currency', 'BDT');
        $post_data['tran_id'] = uniqid(); // tran_id must be unique

        // CUSTOMER INFORMATION
        $post_data['cus_name'] = $request->input('customer_name', 'Customer Name');
        $post_data['cus_email'] = $request->input('customer_email', 'customer@mail.com');
        $post_data['cus_add1'] = $request->input('customer_address', 'Customer Address');
        $post_data['cus_add2'] = '';
        $post_data['cus_city'] = '';
        $post_data['cus_state'] = '';
        $post_data['cus_postcode'] = '';
        $post_data['cus_country'] = 'Bangladesh';
        $post_data['cus_phone'] = $request->input('customer_phone', '8801XXXXXXXXX');
        $post_data['cus_fax'] = '';

        // SHIPMENT INFORMATION
        $post_data['ship_name'] = 'Store Test';
        $post_data['ship_add1'] = 'Dhaka';
        $post_data['ship_add2'] = 'Dhaka';
        $post_data['ship_city'] = 'Dhaka';
        $post_data['ship_state'] = 'Dhaka';
        $post_data['ship_postcode'] = '1000';
        $post_data['ship_phone'] = '';
        $post_data['ship_country'] = 'Bangladesh';

        $post_data['shipping_method'] = 'NO';
        $post_data['product_name'] = $request->input('product_name', 'Computer');
        $post_data['product_category'] = 'Goods';
        $post_data['product_profile'] = 'physical-goods';

        // OPTIONAL PARAMETERS
        $post_data['value_a'] = 'ref001';
        $post_data['value_b'] = 'ref002';
        $post_data['value_c'] = 'ref003';
        $post_data['value_d'] = 'ref004';

        // Before  going to initiate the payment order status need to update as Pending.
        Order::updateOrInsert(
            ['transaction_id' => $post_data['tran_id']],
            [
                'name' => $post_data['cus_name'],
                'email' => $post_data['cus_email'],
                'phone' => $post_data['cus_phone'],
                'amount' => $post_data['total_amount'],
                'status' => 'Pending',
                'address' => $post_data['cus_add1'],
                'currency' => $post_data['currency'],
            ]
        );

        $sslc = new SslCommerzNotification;
        // initiate(Transaction Data , false: Redirect to SSLCOMMERZ gateway/ true: Show all the Payement gateway here )
        $payment_options = $sslc->makePayment($post_data, 'checkout', 'json');

        if (! is_array($payment_options)) {
            Log::error('SSLCommerz AJAX payment initiation failed: '.print_r($payment_options, true));

            return response()->json(['error' => 'Payment initiation failed.'], 500);
        }

        return response()->json($payment_options);

    }

    public function success(Request $request)
    {
        $tran_id = $request->input('tran_id');
        $amount = $request->input('amount');
        $currency = $request->input('currency');

        $sslc = new SslCommerzNotification;

        // Check order status in order table against the transaction id or order id.
        $order_details = Order::where('transaction_id', $tran_id)->first();

        if (! $order_details) {
            return redirect()->route('payment.fail')->with('error', 'Invalid Transaction ID.');
        }

        if ($order_details->payment_status == \App\Enums\PaymentStatus::TO_PAY->value) {
            $validation = $sslc->orderValidate($request->all(), $tran_id, $amount, $currency);

            if ($validation) {
                // Update order status for successful payment
                $order_details->updateStatuses(\App\Enums\OrderStatus::PROCESSING, \App\Enums\PaymentStatus::PAID);

                return redirect()->route('orders.show', $order_details->id)
                    ->with('success', 'Payment completed successfully!');
            } else {
                // Validation failed - keep as to pay but show error
                return redirect()->route('orders.show', $order_details->id)
                    ->with('error', 'Payment validation failed. Please contact support.');
            }
        } elseif ($order_details->payment_status == \App\Enums\PaymentStatus::PAID->value) {
            // Already paid
            return redirect()->route('orders.show', $order_details->id)
                ->with('info', 'Payment was already completed.');
        } else {
            // Invalid payment status
            return redirect()->route('orders.show', $order_details->id)
                ->with('error', 'Invalid payment status.');
        }
    }

    public function paymentSuccessPage()
    {
        return view('paymentGateways.sslCommerzs.success');
    }

    public function paymentFailPage()
    {
        return view('paymentGateways.sslCommerzs.fail');
    }

    public function paymentCancelPage()
    {
        return view('paymentGateways.sslCommerzs.cancel');
    }

    public function fail(Request $request)
    {
        $tran_id = $request->input('tran_id');

        $order_details = Order::where('transaction_id', $tran_id)->first();

        if (! $order_details) {
            return redirect()->route('orders.index')->with('error', 'Order not found.');
        }

        if ($order_details->payment_status == \App\Enums\PaymentStatus::TO_PAY->value) {
            // Keep order as pending but payment failed - user can try again
            return redirect()->route('orders.show', $order_details->id)
                ->with('error', 'Payment failed. You can try again later.');
        } elseif ($order_details->payment_status == \App\Enums\PaymentStatus::PAID->value) {
            return redirect()->route('orders.show', $order_details->id)
                ->with('info', 'Payment was already successful.');
        } else {
            return redirect()->route('orders.show', $order_details->id)
                ->with('error', 'Payment status unknown. Please contact support.');
        }
    }

    public function cancel(Request $request)
    {
        $tran_id = $request->input('tran_id');

        $order_details = Order::where('transaction_id', $tran_id)->first();

        if (! $order_details) {
            return redirect()->route('orders.index')->with('error', 'Order not found.');
        }

        if ($order_details->payment_status == \App\Enums\PaymentStatus::TO_PAY->value) {
            // Mark payment as canceled but keep order
            return redirect()->route('orders.show', $order_details->id)
                ->with('warning', 'Payment was canceled. You can try again later.');
        } elseif ($order_details->payment_status == \App\Enums\PaymentStatus::PAID->value) {
            return redirect()->route('orders.show', $order_details->id)
                ->with('info', 'Payment was already completed.');
        } else {
            return redirect()->route('orders.show', $order_details->id)
                ->with('error', 'Payment status unknown. Please contact support.');
        }
    }

    public function ipn(Request $request)
    {
        // Received all the payment information from the gateway
        if ($request->input('tran_id')) {
            $tran_id = $request->input('tran_id');

            $order_details = Order::where('transaction_id', $tran_id)->first();

            if (! $order_details) {
                echo 'Invalid Transaction';

                return;
            }

            if ($order_details->payment_status == \App\Enums\PaymentStatus::TO_PAY->value) {
                $sslc = new SslCommerzNotification;
                $validation = $sslc->orderValidate($request->all(), $tran_id, $order_details->amount, $order_details->currency);

                if ($validation == true) {
                    // Update order status for successful payment via IPN
                    $order_details->updateStatuses(\App\Enums\OrderStatus::PROCESSING, \App\Enums\PaymentStatus::PAID);
                    echo 'Transaction is successfully Completed';
                } else {
                    echo 'Transaction Validation Failed';
                }
            } elseif ($order_details->payment_status == \App\Enums\PaymentStatus::PAID->value) {
                echo 'Transaction is already successfully Completed';
            } else {
                echo 'Invalid Transaction Status';
            }
        } else {
            echo 'Invalid Data';
        }
    }

    public function processOrderPayment(Order $order)
    {
        if ($order->payment_status !== \App\Enums\PaymentStatus::TO_PAY->value) {
            return back()->with('error', 'This order cannot be paid for.');
        }

        // Generate unique transaction ID for SSLCommerz
        $tran_id = 'SSL-'.time().'-'.$order->id;
        $order->update(['transaction_id' => $tran_id]);

        // Prepare payment data for SSLCommerz
        $post_data = [];
        $post_data['total_amount'] = $order->total_amount;
        $post_data['currency'] = $order->currency;
        $post_data['tran_id'] = $tran_id;

        // Customer Information
        $post_data['cus_name'] = $order->customer_name;
        $post_data['cus_email'] = $order->customer_email;
        $post_data['cus_add1'] = $order->customer_address;
        $post_data['cus_add2'] = '';
        $post_data['cus_city'] = '';
        $post_data['cus_state'] = '';
        $post_data['cus_postcode'] = '';
        $post_data['cus_country'] = 'Bangladesh';
        $post_data['cus_phone'] = $order->customer_phone;
        $post_data['cus_fax'] = '';

        // Shipment Information
        $post_data['ship_name'] = $order->customer_name;
        $post_data['ship_add1'] = $order->customer_address;
        $post_data['ship_add2'] = '';
        $post_data['ship_city'] = '';
        $post_data['ship_state'] = '';
        $post_data['ship_postcode'] = '';
        $post_data['ship_phone'] = $order->customer_phone;
        $post_data['ship_country'] = 'Bangladesh';

        $post_data['shipping_method'] = 'YES';
        $post_data['product_name'] = 'Order #'.$order->order_number;
        $post_data['product_category'] = 'E-commerce';
        $post_data['product_profile'] = 'physical-goods';

        // Custom parameters
        $post_data['value_a'] = $order->id; // Store order ID for reference
        $post_data['value_b'] = $order->order_number;

        $sslc = new SslCommerzNotification;
        $payment_options = $sslc->makePayment($post_data, 'hosted');

        if (! is_array($payment_options)) {
            Log::error('SSLCommerz order payment initiation failed: '.print_r($payment_options, true));

            return back()->with('error', 'Payment initiation failed. Please try again.');
        }

        return $payment_options;
    }

    public function checkTransactionStatus($tran_id)
    {
        $order = Order::where('transaction_id', $tran_id)->first();

        if (! $order) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        $sslc = new SslCommerzNotification;
        $validation = $sslc->orderValidate([], $tran_id, $order->amount, $order->currency);

        return response()->json([
            'transaction_id' => $tran_id,
            'status' => $order->status,
            'amount' => $order->amount,
            'currency' => $order->currency,
            'validated' => $validation,
            'created_at' => $order->created_at,
            'updated_at' => $order->updated_at,
        ]);
    }

    public function refundPayment(Request $request)
    {
        $request->validate([
            'tran_id' => 'required|string',
            'refund_amount' => 'required|numeric|min:0.01',
            'refund_reason' => 'required|string|max:255',
        ]);

        $order = Order::where('transaction_id', $request->tran_id)->first();

        if (! $order) {
            return response()->json(['error' => 'Transaction not found'], 404);
        }

        if ($order->status !== 'Processing' && $order->status !== 'Complete') {
            return response()->json(['error' => 'Cannot refund transaction with status: '.$order->status], 400);
        }

        if ($request->refund_amount > $order->amount) {
            return response()->json(['error' => 'Refund amount cannot exceed original transaction amount'], 400);
        }

        $sslc = new SslCommerzNotification;

        $refundData = [
            'bank_tran_id' => $request->bank_tran_id ?? '',
            'refund_amount' => $request->refund_amount,
            'refund_remarks' => $request->refund_reason,
            'tran_id' => $request->tran_id,
        ];

        $refundResult = $sslc->refundTransaction($refundData);

        if ($refundResult) {
            $order->status = 'Refunded';
            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Refund processed successfully',
                'refund_amount' => $request->refund_amount,
                'transaction_id' => $request->tran_id,
            ]);
        } else {
            return response()->json(['error' => 'Refund failed'], 500);
        }
    }
}
