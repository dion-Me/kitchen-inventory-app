@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold">Stock Movements</h1>
    <p class="text-gray-500 text-sm">
        History of all inventory changes
    </p>
</div>

<table class="w-full bg-white shadow rounded overflow-hidden">
<thead class="bg-gray-200">
<tr>
    <th class="p-3 text-left">Date</th>
    <th class="p-3 text-left">Ingredient</th>
    <th class="p-3 text-left">Type</th>
    <th class="p-3 text-left">Qty</th>
    <th class="p-3 text-left">Note</th>
</tr>
</thead>

<tbody>
@foreach ($movements as $m)
<tr class="border-t hover:bg-gray-50">
    <td class="p-3">{{ $m->created_at }}</td>
    <td class="p-3 font-medium">{{ $m->ingredient->name }}</td>
    <td class="p-3">
        <span class="{{ $m->type == 'IN' ? 'text-green-600 font-semibold' : 'text-red-600 font-semibold' }}">
            {{ $m->type }}
        </span>
    </td>
    <td class="p-3">{{ $m->qty }}</td>
    <td class="p-3 text-gray-600">{{ $m->note }}</td>
</tr>
@endforeach
</tbody>
</table>

@endsection