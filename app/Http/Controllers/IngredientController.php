<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ingredient;

class IngredientController extends Controller
{
    //view
    public function index()
    {
        $ingredients = Ingredient::all();
        return view('ingredients.index', compact('ingredients'));
    }

    //create
    public function create()
    {
        return view('ingredients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:ingredients,name',
            'stock' => 'required|numeric'
        ]);

        Ingredient::create([
            'name' => $request->name,
            'stock' => $request->stock
        ]);

        return redirect('/ingredients');
    }

    //update / edit
    public function edit($id)
    {
        $ingredient = Ingredient::findOrFail($id);
        return view('ingredients.edit', compact('ingredient'));
    }

    public function update(Request $request, $id)
    {
        $ingredient = Ingredient::findOrFail($id);

        $ingredient->update([
            'name' => $request->name,
            'stock' => $request->stock
        ]);

        return redirect('/ingredients');
    }

    //delete
    public function destroy($id)
    {
        $ingredient = Ingredient::findOrFail($id);
        $ingredient->delete();

        return redirect('/ingredients');
    }   
}



