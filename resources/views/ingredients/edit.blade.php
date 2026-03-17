@extends('layouts.app')

@section('content')

    <a href="/ingredients" class="text-gray-500 text-sm mb-4 inline-block">
    ← Back to Ingredients
    </a>

<div class="mb-6">
    <h1 class="text-2xl font-bold">Edit Ingredient</h1>
    <p class="text-gray-500 text-sm">
        Edit ingredient in your inventory
    </p>
</div>
<div class="bg-white p-6 rounded shadow max-w-md">
    <form method="POST" action="/ingredients/{{ $ingredient->id }}" class="space-y-4">
    @csrf

    <div class="mb-4">
    <label class="block mb-1">Name</label>
    <input type="text" name="name"
        value="{{ $ingredient->name }}"
        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <div class="mb-4">
    <label class="block mb-1">Stock</label>
    <input type="number" name="stock"
        value="{{ $ingredient->stock }}"
        class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
    </div>

    <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
    Update
    </button>
</form>
</div>

@endsection
