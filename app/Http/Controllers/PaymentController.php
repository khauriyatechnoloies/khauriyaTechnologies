<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use Razorpay\Api\Api;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\InvoiceMail;

/**
 * Handles Razorpay payment callbacks and invoice generation.
 * 
 * @package App\Http\Controllers
 */
class PaymentController extends Controller
{
    /**
     * Process successful Razorpay payment callback.
     * 
     * Updates order status, generates invoice PDF, sends email, returns redirect.
     * 
     * @param Request $request Razorpay payment_id, etc.
     * @return \Illuminate\Http\JsonResponse
     */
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

            $orderId = session('current_order_id');

            if (!$orderId) {
                return response()->json([
                    'success' => false,
                    'message' => 'Session expired.'
                ]);
            }

            $order = Order::find($orderId);

            if (!$order) {
                return response()->json([
                    'success' => false,
                    'message' => 'Order not found.'
                ]);
            }

            // Update payment status
            $order->update([
                'payment_id' => $request->razorpay_payment_id,
                'status' => 'paid'
            ]);

            // Generate invoice number and tax
            $invoiceNo = 'INV-' . date('Ymd') . '-' . $order->id;
            $tax = $order->final_price * 0.18;

            $order->update([
                'invoice_number' => $invoiceNo,
                'tax_amount' => $tax
            ]);
            $order->load('course');
            // Generate PDF invoice
            $pdf = Pdf::loadView('invoice', [
                'order' => $order
            ])->output();

            $filePath = "invoices/$invoiceNo.pdf";

            Storage::disk('public')->put($filePath, $pdf);

            $order->update([
                'invoice_pdf' => $filePath
            ]);

            // Send invoice email
            Mail::to($order->email)->send(new InvoiceMail($order, $pdf));

            session()->forget('current_order_id');

            return response()->json([
                'success' => true,
                'redirect' => route('thankyou')
            ]);
        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
