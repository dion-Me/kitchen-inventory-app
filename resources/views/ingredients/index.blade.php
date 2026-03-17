@extends('layouts.app')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold"> Ingredients </h1>
    <p class="text-gray-500 text-sm">
        List of every ingredient in your inventory
    </p>
</div>

<a href="/ingredients/create" class="bg-blue-600 text-white px-4 py-2 rounded inline-block mb-4 hover:bg-blue-700">
    + Add Ingredient
</a>

<table class="w-full bg-white shadow rounded overflow-hidden">
<thead class="bg-gray-200">
<tr>
    <th class="p-3 text-left">ID</th>
    <th class="p-3 text-left">Name</th>
    <th class="p-3 text-left">Stock</th>
    <th class="p-3 text-left">Action</th>
</tr>
</thead>

<tbody>
@foreach ($ingredients as $ingredient)
<tr class="border-t hover:bg-gray-50">
    <td class="p-3">{{ $ingredient->id }}</td>
    <td class="p-3 font-medium">{{ $ingredient->name }}</td>
    <td class="p-3">{{ $ingredient->stock }}</td>
    <td class="p-3 space-x-2">
        <a href="/ingredients/{{ $ingredient->id }}/edit"
           class="text-blue-600 hover:underline">
           Edit
        </a>

        <form method="POST"
              action="/ingredients/{{ $ingredient->id }}/delete"
              class="inline">
            @csrf
            <button class="text-red-600 hover:underline">
                Delete
            </button>
        </form>
    </td>
</tr>
@endforeach
</tbody>
</table>

@endsection