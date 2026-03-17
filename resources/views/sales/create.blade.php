@extends('layouts.app')

@section('content')

<div class="mb-6">
    <h1 class="text-2xl font-bold">Sales</h1>
    <p class="text-gray-500 text-sm">
        Record a menu sale and deduct ingredients automatically
    </p>
</div>

@if(session('error'))
    <div class="mb-4 p-3 bg-red-100 text-red-700 rounded">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="mb-4 p-3 bg-green-100 text-green-700 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white p-6 rounded shadow max-w-md">
    <form method="POST" action="/sales" class="space-y-4">
        @csrf

        <div>
            <label class="block mb-1">Menu</label>
            <select name="menu_id"
                class="w-full border rounded px-3 py-2 bg-white appearance-none focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach ($menus as $menu)
                    <option value="{{ $menu->id }}">
                        {{ $menu->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block mb-1">Qty</label>
            <input type="number" name="qty"
                class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Sell
        </button>
    </form>
</div>

@endsection