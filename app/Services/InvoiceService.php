<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class InvoiceService
{
    /**
     * Generate an invoice for a confirmed order.
     */
    public function generate(Order $order): Invoice
    {
        $locale = 'fr'; // Always generate invoice in French

        $invoice = Invoice::create([
            'invoice_number' => Invoice::generateInvoiceNumber(),
            'order_id' => $order->id,
            'amount' => $order->total_price,
            'language' => $locale,
            'generated_at' => now(),
        ]);

        $this->generatePdf($invoice, $order);

        return $invoice;
    }

    /**
     * Generate and store the PDF file for an invoice.
     */
    protected function generatePdf(Invoice $invoice, Order $order): void
    {
        $order->load('product');

        $data = [
            'invoice' => $invoice,
            'order' => $order,
        ];

        $pdf = Pdf::loadView('admin.invoices.pdf', $data)
            ->setPaper('a4')
            ->setOption('isRemoteEnabled', true)
            ->setOption('defaultFont', 'DejaVu Sans');

        $directory = 'invoices';
        Storage::disk('public')->makeDirectory($directory);

        $filename = "{$directory}/invoice-{$invoice->invoice_number}.pdf";
        Storage::disk('public')->put($filename, $pdf->output());

        $invoice->update(['pdf_path' => $filename]);
    }
}
