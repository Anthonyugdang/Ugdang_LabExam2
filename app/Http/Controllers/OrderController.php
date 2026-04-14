<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\RiceMenu;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('RiceMenu')->latest()->get();
        return view('order.index', compact('orders'));
    }

    public function create()
    {
        $riceItems = RiceMenu::all();
        return view('order.create', compact('riceItems'));
    }

    public function store(Request $request)
    {
        $request->validate([
            // Change 'rice_menu' to 'rice_menus'
            'rice_menu_id' => 'required|exists:rice_menus,id',
            'quantity' => 'required|numeric|min:0.1',
        ]);

        $rice = RiceMenu::findOrFail($request->rice_menu_id);

        if ($rice->stock < $request->quantity) {
            return back()->withErrors(['quantity' => 'Not enough stock! Only ' . $rice->stock . 'kg left.']);
        }

        $totalAmount = $request->quantity * $rice->price;

        Order::create([
            'rice_menu_id' => $request->rice_menu_id,
            'quantity' => $request->quantity,
            'total_amount' => $totalAmount,
        ]);

        $rice->decrement('stock', $request->quantity);

        return redirect()->route('order.index')->with('success', 'Order placed successfully!');
    }
}