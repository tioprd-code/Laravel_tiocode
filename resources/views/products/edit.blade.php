<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Entry — Stockz ID</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #0f0f0f; color: #f0f0f0; }
        .font-syne { font-family: 'Syne', sans-serif; }
        .skena-input { background: transparent; border: 2px solid #333; transition: all 0.3s ease; }
        .skena-input:focus { border-color: #ff4d00; outline: none; box-shadow: 4px 4px 0px #ff4d00; }
        .btn-skena { border: 2px solid #f0f0f0; box-shadow: 6px 6px 0px #3b82f6; transition: all 0.2s ease; } /* Biru untuk Edit */
        .btn-skena:hover { transform: translate(-2px, -2px); box-shadow: 8px 8px 0px #3b82f6; }
    </style>
</head>
<body class="p-8">

    <div class="max-w-2xl mx-auto">
        <header class="mb-12 border-b-4 border-white pb-6">
            <a href="{{ route('products.index') }}" class="text-xs uppercase tracking-widest text-gray-500 hover:text-blue-500">← Abort Changes</a>
            <h1 class="text-6xl font-800 font-syne uppercase tracking-tighter mt-4 text-blue-500">Edit Mode<span class="text-white">.</span></h1>
        </header>

        <div class="bg-zinc-900 p-8 border-2 border-gray-800 relative">
            <div class="absolute top-0 right-0 bg-blue-500 text-black text-[10px] font-bold px-4 py-1 uppercase italic">
                Update Record ID: #{{ $product->id }}
            </div>

            <form action="{{ route('products.update', $product->id) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-xs uppercase tracking-[0.3em] text-gray-500 mb-2">Product Identity</label>
                    <input type="text" name="products_name" value="{{ $product->products_name }}" required
                        class="w-full p-4 text-xl font-syne font-bold skena-input uppercase text-blue-500">
                </div>

                <div class="grid grid-cols-2 gap-8">
                    <div>
                        <label class="block text-xs uppercase tracking-[0.3em] text-gray-500 mb-2">Stock Unit</label>
                        <input type="number" name="stock" value="{{ $product->stock }}" required
                            class="w-full p-4 text-xl font-mono skena-input">
                    </div>
                    <div>
                        <label class="block text-xs uppercase tracking-[0.3em] text-gray-500 mb-2">Price (IDR)</label>
                        <input type="number" name="price" value="{{ $product->price }}" required
                            class="w-full p-4 text-xl font-mono skena-input text-blue-500">
                    </div>
                </div>

                <div class="pt-6 border-t border-gray-800 flex justify-between items-center">
                    <p class="text-[10px] text-gray-600 uppercase tracking-widest leading-tight">
                        Overwriting data in the master cluster.<br>Think twice before saving.
                    </p>
                    <button type="submit" class="bg-white text-black font-800 font-syne py-4 px-10 uppercase italic btn-skena">
                        Update Item
                    </button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>