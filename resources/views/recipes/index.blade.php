@extends('layouts.app')

@section('content')

<a href="/menus" class="text-gray-500 text-sm mb-4 inline-block">
    ← Back to Menus
</a>

<div class="mb-6">
    <h1 class="text-2xl font-bold">Recipe for {{ $menu->name }}</h1>
    <p class="text-gray-500 text-sm">
        Define ingredients used for this menu
    </p>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- LEFT: FORM -->
    <div class="bg-white p-6 rounded shadow">
        <form method="POST" action="/recipes" class="space-y-4">
            @csrf

            <input type="hidden" name="menu_id" value="{{ $menu->id }}">

            <h1 class="text-2xl font-bold">Add Ingredient</h1>
            <div class="relative">
                <select name="ingredient_id"
                    class="w-full border rounded px-3 py-2 bg-white appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        class="w-full border rounded px-3 py-2 bg-white appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @foreach ($ingredients as $ingredient)
                        <option value="{{ $ingredient->id }}">
                            {{ $ingredient->name }}
                        </option>
                    @endforeach
                </select>

                <div class="absolute inset-y-0 right-2 flex items-center pointer-events-none">
                    ▼
                </div>
            </div>

            <div>
                <label class="block mb-1">Qty</label>
                <input type="number" name="qty"
                    class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Add Ingredient
            </button>
        </form>
    </div>

    <!-- RIGHT: TABLE -->
    <div class="bg-white p-6 rounded shadow">
        <table class="w-full">
            <thead class="bg-white-200">
                <tr>
                    <th class="p-3 text-left">Ingredient</th>
                    <th class="p-3 text-left">Qty</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($recipes as $recipe)
                <tr class="border-t hover:bg-gray-50">
                    <td class="p-3 font-medium">{{ $recipe->ingredient->name }}</td>
                    <td class="p-3">{{ $recipe->qty }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

@endsection