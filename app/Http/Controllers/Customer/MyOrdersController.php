<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class MyOrdersController extends Controller
{
    public function index(Request $request)
    {
        $orders = null;

        if ($request->filled('guest_code')) {
            $customer = Customer::where('guest_code', trim($request->guest_code))->first();

            if ($customer) {
                $orders = Order::with(['vendor', 'items'])
                    ->where('customer_id', $customer->id)
                    ->latest()
                    ->get();
            } else {
                $orders = collect(); // empty
            }
        }

        return view('customer.my_orders', compact('orders'));
    }
}