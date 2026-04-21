@if($order && $order->invoice_pdf)
<button wire:click="downloadInvoice">
    Download Invoice
</button>
@endif