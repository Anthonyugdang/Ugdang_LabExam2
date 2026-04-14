<?php

namespace App\Http\Controllers;

use App\Models\RiceMenu;
use Illuminate\Http\Request;

class RiceController extends Controller
{
    // Display the table of all rice
    public function index()
    {
        $riceItem = ricemenu::all();
        return view('rice.index', compact('riceItem'));
    }

    public function create()
    {
        return view('rice.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        RiceMenu::create($request->all());
        return redirect()->route('rice.index');
    }
    public function edit($id)
    {
        $rice = RiceMenu::findOrFail($id);
        return view('rice.edit', compact('rice'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $rice = RiceMenu::findOrFail($id);
        $rice->update($request->all());

        return redirect()->route('rice.index')->with('success', 'Rice variety updated successfully!');
    }

    public function destroy($id)
    {   
        $rice = RiceMenu::findOrFail($id);
        $rice->delete();

        return redirect()->route('rice.index')->with('success', 'Rice variety deleted.');
    }   
}