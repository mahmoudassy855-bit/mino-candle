<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class AccountController extends Controller
{
    public function orders()
    {
        $customer = Customer::findOrFail(session('customer_id'));
        $orders = $customer->orders()->with('items')->latest()->get();

        return view('account.orders', compact('customer', 'orders'));
    }
}
