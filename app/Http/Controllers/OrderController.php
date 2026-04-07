<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Evidence;

class OrderController extends Controller
{
    
    public function search(Request $request)
    {
        $order = Order::where('invoice_number', $request->invoice)->first();
        return view('result', compact('order'));
    }

    
    public function index()
    {
        $orders = Order::latest()->get();
        return view('orders.index', compact('orders'));
    }

   
    public function create()
    {
        return view('orders.create');
    }

    
    public function store(Request $request)
    {
        Order::create([
            'invoice_number' => $request->invoice,
            'user_id' => 1,
            'status_id' => 1
        ]);

        return redirect('/orders');
    }

    
    public function show(Order $order)
    {
        return view('orders.show', compact('order'));
    }

    
    public function edit(Order $order)
    {
        return view('orders.edit', compact('order'));
    }

    
    public function update(Request $request, Order $order)
    {
        $order->invoice_number = $request->invoice;
        $order->save();

        return redirect('/orders');
    }

   
    public function updateStatus(Request $request, Order $order)
    {
        $order->status_id = $request->status;
        $order->save();

        return back();
    }

    
    public function uploadEvidence(Request $request, Order $order)
    {
        $request->validate([
            'photo' => 'required|image'
        ]);

        $path = $request->file('photo')->store('evidences', 'public');

        Evidence::create([
            'photo' => $path,
            'order_id' => $order->id
        ]);

        return back();
    }

   
    public function destroy(Order $order)
    {
        $order->delete();
        return back();
    }

    
    public function archived()
    {
        $orders = Order::onlyTrashed()->get();
        return view('orders.archived', compact('orders'));
    }

    
    public function restore($id)
    {
        Order::withTrashed()->find($id)->restore();
        return back();
    }
}