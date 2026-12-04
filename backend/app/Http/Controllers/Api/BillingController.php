<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class BillingController extends Controller
{
    public function getPendingInvoices(Request $request)
    {
        $status = $request->get('status', 'pending');
        $query = Invoice::with(['patient', 'items']);

        if ($status === 'pending') {
            $query->whereIn('status', ['unpaid', 'partially_paid']);
        } elseif ($status === 'paid') {
            $query->where('status', 'paid');
        }

        $invoices = $query->orderBy('created_at', 'desc')->get();

        return response()->json(['invoices' => $invoices]);
    }

    public function collectPayment(Request $request, int $invoiceId)
    {
        $invoice = Invoice::find($invoiceId);
        if (!$invoice) {
            return response()->json(['message' => 'Invoice not found.'], 404);
        }

        $validated = $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'payment_method' => 'required|string|in:Cash,POS,Bank Transfer,Insurance,Remita,Paystack',
            'transaction_reference' => 'nullable|string|max:120',
            'apply_nhis' => 'nullable|boolean',
        ]);

        $cashier = Auth::user()->staff;
        $cashierId = $cashier ? $cashier->id : null;

        DB::transaction(function () use ($invoice, $validated, $cashierId) {
            // Apply NHIS 90% coverage (10% co-payment) when requested and not yet applied
            if (!empty($validated['apply_nhis']) && (float) $invoice->discount_amount <= 0) {
                $invoice->discount_amount = round((float) $invoice->total_amount * 0.90, 2);
            }

            // 1. Create the payment record
            Payment::create([
                'invoice_id' => $invoice->id,
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'transaction_reference' => $validated['transaction_reference'] ?? null,
                'cashier_id' => $cashierId
            ]);

            // 2. Update the invoice paid amount
            $invoice->paid_amount = round((float) $invoice->paid_amount + (float) $validated['amount'], 2);

            // Calculate final balance (with 0.01 rounding tolerance)
            $outstanding = round((float) $invoice->total_amount - (float) $invoice->discount_amount - (float) $invoice->paid_amount, 2);

            if ($outstanding <= 0.01) {
                $invoice->status = 'paid';
            } else {
                $invoice->status = 'partially_paid';
            }

            $invoice->save();
        });

        return response()->json([
            'message' => 'Payment received and recorded successfully.',
            'invoice' => $invoice->load('payments')
        ]);
    }

    public function showInvoice(int $id)
    {
        $invoice = Invoice::with(['patient', 'items', 'payments.cashier'])->find($id);
        if (!$invoice) {
            return response()->json(['message' => 'Invoice not found.'], 404);
        }

        return response()->json(['invoice' => $invoice]);
    }
}
