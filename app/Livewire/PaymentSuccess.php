<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Razorpay\Api\Api;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

use App\Mail\InvoiceMail;
use App\Helpers\InvoiceHelper;

class PaymentSuccess extends Component
{
    protected $listeners = ['verifyPayment'];

    public $order;

    public function mount()
    {
        $this->order = Order::where('razorpay_order_id', session('razorpay_order_id'))->first();
    }

    public function verifyPayment($paymentId)
    {
        try {

            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );

            $payment = $api->payment->fetch($paymentId);

            if (!in_array($payment->status, ['captured', 'authorized'])) {
                return;
            }

            $order = Order::where('payment_id', $paymentId)
                ->orWhere('razorpay_order_id', session('razorpay_order_id'))
                ->first();

            if (!$order) {
                return;
            }

            // invoice number
            $invoiceNo = InvoiceHelper::generate();

            // GST calculation
            $tax = $order->final_price * 0.18;

            $order->update([
                'status' => 'paid',
                'invoice_number' => $invoiceNo,
                'tax_amount' => $tax,
                'payment_id' => $paymentId
            ]);

            // PDF generate (IMPORTANT FIX: Pdf not PDF)
            $pdf = Pdf::loadView('invoice', [
                'order' => $order
            ])->output();

            // store PDF
            $filePath = "invoices/$invoiceNo.pdf";

            Storage::disk('public')->put($filePath, $pdf);

            $order->update([
                'invoice_pdf' => $filePath
            ]);

            // email send
            Mail::to($order->email)->send(new InvoiceMail($pdf));

            session()->forget('razorpay_order_id');

            return redirect()->route('thankyou');
        } catch (\Exception $e) {
            dd($e->getMessage());
        }
    }

    // ✅ FIXED DOWNLOAD METHOD (no confusion)
    public function downloadInvoice()
    {
        $order = $this->order;

        if (!$order || !$order->invoice_pdf) {
            abort(404, 'Invoice not found');
        }

        return Storage::disk('public')->download($order->invoice_pdf);
    }

    public function render()
    {
        return view('livewire.payment-success', [
            'order' => $this->order
        ]);
    }
}
