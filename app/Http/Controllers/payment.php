<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Razorpay\Api\Api;

class PaymentController extends Controller
{
    public function success(Request $request)
    {
        try {

            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $payment = $api->payment->fetch($request->razorpay_payment_id);

            if ($payment->status !== 'captured' && $payment->status !== 'authorized') {
                return response()->json([
                    'success' => false,
                    'message' => 'Payment failed.'
                ]);
            }

            // 🔥 Get order from session instead of searching by razorpay_order_id
            $orderId = session('current_order_id');

            if (!$orderId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session expired. Please try again.'
                ]);
            }

            $order = Order::find($orderId);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found.'
                ]);
            }

            $order->update([
                'payment_id' => $request->razorpay_payment_id,
                'status' => 'paid'
            ]);

            // clear session
            session()->forget('current_order_id');

            return response()->json([
                'success' => true,
                'redirect' => route('thankyou')
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => 'Payment verification failed.'
            ]);
        }
    }
}
