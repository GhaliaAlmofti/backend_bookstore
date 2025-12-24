<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{

    public function index()
    {
        return response()->json(PaymentMethod::all());
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|unique:payment_methods,name',
            'is_active' => 'boolean'
        ]);

        $method = PaymentMethod::create($data);
        return response()->json($method, 201);
    }


    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $data = $request->validate([
            'name' => 'string|unique:payment_methods,name,' . $paymentMethod->id,
            'is_active' => 'boolean'
        ]);

        $paymentMethod->update($data);
        return response()->json([
            'message' => 'Payment method updated',
            'data' => $paymentMethod
        ]);
    }


    public function destroy(PaymentMethod $paymentMethod)
    {
        $paymentMethod->delete();
        return response()->json(['message' => 'Payment method removed']);
    }
}
