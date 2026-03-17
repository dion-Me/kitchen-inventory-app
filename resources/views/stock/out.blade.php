@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold">Stock Out</h1>
    <p class="text-gray-500 text-sm">
        Remove stock from your inventory
    </p>
</div>

<div class="bg-white p-6 rounded shadow max-w-md">
    <form method="POST" action="/stock-out" class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1">Ingredient</label>
            <select name="ingredient_id"
                class="w-full border rounded px-3 py-2 bg-white appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach ($ingredients as $ingredient)
                    <option value="{{ $ingredient->id }}">
                        {{ $ingredient->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1">Qty</label>
            <input type="number" name="qty"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block mb-1">Note</label>
            <input type="text" name="note"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save
        </button>
    </form>
</div>

@endsection