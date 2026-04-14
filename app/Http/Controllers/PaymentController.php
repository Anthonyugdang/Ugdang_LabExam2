<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    // Display payment history
    public function index()
    {
        $payments = Payment::with('order.riceMenu')->latest()->get();
        return view('payment.index', compact('payments'));
    }

    // Process the payment
    public function store(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'amount_paid' => 'required|numeric',
        ]);

        Payment::create([
            'order_id' => $request->order_id,
            'amount_paid' => $request->amount_paid,
            'status' => 'Paid'
        ]);

        return redirect()->back()->with('success', 'Payment processed and recorded!');
    }
}