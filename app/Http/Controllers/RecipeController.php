<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Recipe;
use App\Models\Menu;
use App\Models\Ingredient;

class RecipeController extends Controller
{
    public function index($menu_id)
    {
        $menu = Menu::findOrFail($menu_id);
        $ingredients = Ingredient::all();
        $recipes = Recipe::where('menu_id', $menu_id)->get();

        return view('recipes.index', compact('menu', 'ingredients', 'recipes'));
    }

    public function store(Request $request)
    {
        Recipe::create([
            'menu_id' => $request->menu_id,
            'ingredient_id' => $request->ingredient_id,
            'qty' => $request->qty
        ]);

        return back();
    }
}
