<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Sale;
use App\Models\Menu;
use App\Models\Recipe;
use App\Models\Ingredient;
use App\Models\StockMovement;

class SaleController extends Controller
{

    public function create()
    {
        $menus = Menu::all();
        return view('sales.create', compact('menus'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'menu_id' => 'required',
            'qty' => 'required|numeric|min:1'
        ]);

        try {
            DB::transaction(function () use ($request) {

                $menu = Menu::findOrFail($request->menu_id);

                $sale = Sale::create([
                    'menu_id' => $menu->id,
                    'qty' => $request->qty,
                    'created_at' => now()
                ]);

                $recipes = Recipe::where('menu_id', $menu->id)->get();

                foreach ($recipes as $recipe) {

                    $ingredient = Ingredient::find($recipe->ingredient_id);
                    $deduction = $recipe->qty * $request->qty;

                    if ($ingredient->stock < $deduction) {
                        throw new \Exception("Stock not enough for " . $ingredient->name);
                    }

                    $ingredient->stock -= $deduction;
                    $ingredient->save();

                    StockMovement::create([
                        'ingredient_id' => $ingredient->id,
                        'type' => 'OUT',
                        'qty' => $deduction,
                        'note' => 'SALE',
                        'created_at' => now()
                    ]);
                }
            });

            return redirect('/ingredients')->with('success', 'Sale success');

        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect('/ingredients');
    }
}
