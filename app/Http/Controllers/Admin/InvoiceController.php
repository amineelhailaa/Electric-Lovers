<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with('order')
            ->latest('generated_at')
            ->paginate(20);

        return view('admin.invoices.index', compact('invoices'));
    }

    public function download(Invoice $invoice)
    {
        if (!$invoice->pdf_path || !file_exists(storage_path('app/public/' . $invoice->pdf_path))) {
            return redirect()->back()->with('error', __('invoices.not_found'));
        }

        return response()->download(
            storage_path('app/public/' . $invoice->pdf_path),
            "invoice-{$invoice->invoice_number}.pdf"
        );
    }

    public function destroy(Invoice $invoice)
    {
        if ($invoice->pdf_path && file_exists(storage_path('app/public/' . $invoice->pdf_path))) {
            unlink(storage_path('app/public/' . $invoice->pdf_path));
        }

        $invoice->delete();

        return redirect()->route('admin.invoices.index')->with('success', __('invoices.deleted'));
    }
}
