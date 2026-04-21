<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InvoiceMail extends Mailable
{
    use SerializesModels;

    public $order;
    public $pdf;

    public function __construct($order, $pdf)
    {
        $this->order = $order;
        $this->pdf = $pdf;
    }

    public function build()
    {
        return $this->subject('Your Invoice')
            ->view('emails.invoice')
            ->with(['order' => $this->order])
            ->attachData(
                $this->pdf,
                $this->order->invoice_number . '.pdf',
                ['mime' => 'application/pdf']
            );
    }
}
