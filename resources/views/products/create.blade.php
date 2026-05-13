<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product — Stockz ID</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;500;700&family=Syne:wght@400;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Space Grotesk', sans-serif; background-color: #0f0f0f; color: #f0f0f0; }
        .font-syne { font-family: 'Syne', sans-serif; }
        .skena-input { 
            background: transparent; 
            border: 2px solid #333; 
            transition: all 0.3s ease;
        }
        .skena-input:focus { 
            border-color: #ff4d00; 
            outline: none; 
            box-shadow: 4px 4px 0px #ff4d00;
        }
        .btn-skena {
            border: 2px solid #f0f0f0;
            box-shadow: 6px 6px 0px #ff4d00;
            transition: all 0.2s ease;
        }
        .btn-skena:hover {
            transform: translate(-2px, -2px);
            box-shadow: 8px 8px 0px #ff4d00;
        }
        .btn-skena:active {
            transform: translate(2px, 2px);
            box-shadow: 2px 2px 0px #ff4d00;
        }
    </style>
</head>
<body class="p-8">

    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <header class="mb-12 border-b-4 border-white pb-6">
            <a href="{{ route('products.index') }}" class="text-xs uppercase tracking-widest text-gray-500 hover:text-[#ff4d00] transition-colors">← Back to Warehouse</a>
            <h1 class="text-6xl font-800 font-syne uppercase tracking-tighter mt-4">New Entry<span class="text-[#ff4d00]">.</span></h1>
        </header>

        <!-- Form Section -->
        <div class="bg-zinc-900 p-8 border-2 border-gray-800 relative overflow-hidden">
            <!-- Decorative Element -->
            <div class="absolute top-0 right-0 bg-[#ff4d00] text-black text-[10px] font-bold px-4 py-1 uppercase italic tracking-tighter">
                System Input v1.0
            </div>

            <form action="{{ route('products.store') }}" method="POST" class="space-y-8">
                @csrf
                
                <!-- Product Name -->
                <div>
                    <label class="block text-xs uppercase tracking-[0.3em] text-gray-500 mb-2">Product Identity</label>
                    <input type="text" name="products_name" placeholder="E.G. OVERSIZE TEES BLACK" required
                        class="w-full p-4 text-xl font-syne font-bold skena-input uppercase">
                </div>

                <div class="grid grid-cols-2 gap-8">
                    <!-- Stock -->
                    <div>
                        <label class="block text-xs uppercase tracking-[0.3em] text-gray-500 mb-2">Stock Unit</label>
                        <input type="number" name="stock" placeholder="00" required
                            class="w-full p-4 text-xl font-mono skena-input">
                    </div>

                    <!-- Price -->
                    <div>
                        <label class="block text-xs uppercase tracking-[0.3em] text-gray-500 mb-2">Price (IDR)</label>
                        <input type="number" name="price" placeholder="50000" required
                            class="w-full p-4 text-xl font-mono skena-input text-[#ff4d00]">
                    </div>
                </div>

                <!-- Footer Form -->
                <div class="pt-6 border-t border-gray-800 flex justify-between items-center">
                    <p class="text-[10px] text-gray-600 uppercase tracking-widest leading-tight">
                        Ensure all data is valid<br>before committing to database.
                    </p>
                    <button type="submit" class="bg-white text-black font-800 font-syne py-4 px-10 uppercase italic btn-skena">
                        Publish Item
                    </button>
                </div>
            </form>
        </div>

        <footer class="mt-12 text-[10px] uppercase tracking-[0.5em] text-gray-600">
            TIO-APP // DATA_ENTRY_MODULE // 2026
        </footer>
    </div>

</body>
</html>