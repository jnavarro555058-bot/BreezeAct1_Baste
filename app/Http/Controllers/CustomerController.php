<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::withCount('bookings')->orderBy('name')->get();

        return view('customers.index', compact('customers'));
    }
}
