<?php

namespace App\Http\Controllers;

use App\Models\Payment;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with(['booking.room', 'booking.customer'])->latest()->get();

        return view('payments.index', compact('payments'));
    }
}
