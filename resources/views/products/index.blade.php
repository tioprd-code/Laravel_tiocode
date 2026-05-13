<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Stockz ID - Product List</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #0f0f0f; color: #f0f0f0; }
        .font-syne { font-family: 'Syne', sans-serif; }
        .skena-border { border: 2px solid #f0f0f0; box-shadow: 6px 6px 0px #ff4d00; }
        .skena-card:hover { transform: translate(-2px, -2px); box-shadow: 8px 8px 0px #ff4d00; transition: all 0.2s ease; }
    </style>
</head>
<body class="p-8">

    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <header class="flex justify-between items-end mb-12 border-b-4 border-white pb-6">
            <div>
                <h1 class="text-6xl font-800 font-syne uppercase tracking-tighter">Inventory<span class="text-[#ff4d00]">.</span></h1>
                <p class="text-gray-400 mt-2 uppercase tracking-widest text-sm">Product Control Center / Tio-App</p>
            </div>
            <a href="{{ route('products.create') }}" class="bg-[#ff4d00] text-black font-bold py-3 px-6 skena-border hover:bg-white transition-colors duration-300 uppercase italic">
                + Add Item
            </a>
        </header>

        <!-- Status Bar -->
        <div class="grid grid-cols-3 gap-4 mb-8">
            <div class="border border-gray-700 p-4">
                <span class="block text-xs uppercase text-gray-500">Total Items</span>
                <span class="text-3xl font-bold font-syne">{{ $products->count() }}</span>
            </div>
            <div class="border border-gray-700 p-4 bg-white text-black">
                <span class="block text-xs uppercase text-gray-400">Status</span>
                <span class="text-3xl font-bold font-syne italic">ACTIVE</span>
            </div>
            <div class="border border-gray-700 p-4">
                <span class="block text-xs uppercase text-gray-500">System</span>
                <span class="text-3xl font-bold font-syne uppercase">Stable</span>
            </div>
        </div>

        <!-- Table / List -->
        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr class="text-left border-b border-gray-700">
                        <th class="py-4 uppercase text-sm tracking-widest text-gray-500">Product Identity</th>
                        <th class="py-4 uppercase text-sm tracking-widest text-gray-500">Stock</th>
                        <th class="py-4 uppercase text-sm tracking-widest text-gray-500">Price</th>
                        <th class="py-4 uppercase text-sm tracking-widest text-gray-500 text-right">Settings</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($products as $product)
                    <tr class="border-b border-gray-800 hover:bg-zinc-900 transition-colors group">
                        <td class="py-6">
                            <span class="text-2xl font-bold font-syne group-hover:text-[#ff4d00]">{{ $product->products_name }}</span>
                        </td>
                        <td class="py-6">
                            <span class="bg-zinc-800 px-3 py-1 text-sm">{{ $product->stock }} Units</span>
                        </td>
                        <td class="py-6 font-mono text-xl">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </td>
                        <td class="py-6 text-right">
                            <div class="flex justify-end gap-4">
                                <a href="{{ route('products.edit', $product->id) }}" class="uppercase text-xs font-bold border-b-2 border-white hover:text-[#ff4d00] hover:border-[#ff4d00]">Edit</a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="uppercase text-xs font-bold text-red-500 border-b-2 border-red-500 hover:bg-red-500 hover:text-white">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-20 text-center italic text-gray-600">No data available in this sector.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <footer class="mt-20 text-[10px] uppercase tracking-[0.5em] text-gray-600 text-center">
            Designed for UI/UX Excellence • 2026 Edition
        </footer>
    </div>

</body>
</html>