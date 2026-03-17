<!DOCTYPE html>
<html>
<head>
    <title>Kitchen Inventory</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 text-gray-800">

<!-- NAVBAR -->
<div class="bg-white shadow sticky top-0 z-10">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- LEFT: BRAND -->
        <div class="flex items-center space-x-3">
            <img src="/logo.png" alt="Logo" class="h-10 w-10 object-contain">
            <span class="font-semibold text-lg">
                Kitchen Inventory
            </span>
        </div>

        <!-- RIGHT: NAV -->
        <nav class="flex items-center space-x-6 text-sm font-medium">

            <a href="/ingredients"
               class="text-gray-600 hover:text-blue-600 transition">
               Ingredients
            </a>

            <a href="/menus"
               class="text-gray-600 hover:text-blue-600 transition">
               Menus
            </a>

            <a href="/sales"
               class="text-gray-600 hover:text-blue-600 transition">
               Sales
            </a>

            <div class="border-l h-5"></div>

            <a href="/stock-in"
               class="text-gray-600 hover:text-green-600 transition">
               Stock In
            </a>

            <a href="/stock-out"
               class="text-gray-600 hover:text-red-600 transition">
               Stock Out
            </a>

            <a href="/movements"
               class="text-gray-600 hover:text-blue-600 transition">
               Movements
            </a>

        </nav>
    </div>
</div>

<!-- CONTENT -->
<div class="max-w-7xl mx-auto p-6">
    @yield('content')
</div>

</body>
</html>