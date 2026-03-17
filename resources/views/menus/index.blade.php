@extends('layouts.app')

@section('content')

<div class="flex justify-between items-center mb-6">
    <div>
        <h1 class="text-2xl font-bold">Menus</h1>
        <p class="text-gray-500 text-sm">
            List of available menus
        </p>
    </div>

    <a href="/menus/create"
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        + Add Menu
    </a>
</div>

<table class="w-full bg-white shadow rounded overflow-hidden table-fixed">
<thead class="bg-gray-200">
<tr>
    <th class="w-1/2 p-3 text-center">Name</th>
    <th class="w-1/2 p-3 text-center">Action</th>
</tr>
</thead>

<tbody>
@foreach ($menus as $menu)
<tr class="border-t hover:bg-gray-50">
    <td class="p-3 text-center font-medium">
        {{ $menu->name }}
    </td>

    <td class="p-3 text-center space-x-4">

        <a href="/recipes/{{ $menu->id }}"
           class="text-green-600 hover:underline">
           Recipe
        </a>

        <a href="/menus/{{ $menu->id }}/edit"
           class="text-blue-600 hover:underline">
           Edit
        </a>

        <form method="POST"
              action="/menus/{{ $menu->id }}/delete"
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