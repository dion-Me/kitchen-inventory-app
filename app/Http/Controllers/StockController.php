<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingredient;
use App\Models\StockMovement;

class StockController extends Controller
{

    //in
    public function create()
    {
        $ingredients = Ingredient::all();
        return view('stock.in', compact('ingredients'));
    }

    public function store(Request $request)
    {
        $ingredient = Ingredient::findOrFail($request->ingredient_id);

        $request->validate([
            'ingredient_id' => 'required',
            'qty' => 'required|numeric|min:1',
        ]);

        // add stock
        $ingredient->stock += $request->qty;
        $ingredient->save();

        // record movement
        StockMovement::create([
            'ingredient_id' => $ingredient->id,
            'type' => 'IN',
            'qty' => $request->qty,
            'note' => $request->note,
            'created_at' => now()
        ]);

        return redirect('/ingredients');
    }

    //out
    public function outForm()
    {
        $ingredients = Ingredient::all();
        return view('stock.out', compact('ingredients'));
    }

    public function outStore(Request $request)
    {
        $ingredient = Ingredient::findOrFail($request->ingredient_id);

        $request->validate([
            'ingredient_id' => 'required',
            'qty' => 'required|numeric|min:1',
        ]);

        if ($ingredient->stock < $request->qty) {
            return back()->with('error', 'Stock not enough');
        }

        // reduce stock
        $ingredient->stock -= $request->qty;
        $ingredient->save();

        // record movement
        StockMovement::create([
            'ingredient_id' => $ingredient->id,
            'type' => 'OUT',
            'qty' => $request->qty,
            'note' => $request->note,
            'created_at' => now()
        ]);

        return redirect('/ingredients');
    }

    //history
    public function history()
    {
        $movements = StockMovement::with('ingredient')->latest()->get();
        return view('stock.history', compact('movements'));
    }
}
