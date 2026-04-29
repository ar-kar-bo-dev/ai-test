<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800">

    {{-- Header --}}
    <header class="bg-white shadow-sm sticky top-0 z-10">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between">
            <a href="{{ route('catalog.index') }}" class="text-xl font-bold tracking-tight text-blue-600">
                Our Store
            </a>
            <a href="{{ route('products.index') }}" class="text-sm text-gray-500 hover:text-blue-600">
                Admin →
            </a>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-6 py-12">

        {{-- Breadcrumb --}}
        <nav class="text-sm text-gray-400 mb-8">
            <a href="{{ route('catalog.index') }}" class="hover:text-blue-600">Catalog</a>
            <span class="mx-2">/</span>
            <span class="text-gray-600">{{ $product->name }}</span>
        </nav>

        <div class="bg-white rounded-2xl shadow overflow-hidden lg:flex">

            {{-- Product Image --}}
            <div class="lg:w-1/2 bg-gray-100 flex items-center justify-center min-h-72">
                @if ($product->image)
                    <img src="{{ Storage::url($product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover max-h-[480px]">
                @else
                    <div class="flex flex-col items-center justify-center text-gray-300 py-20">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-24 w-24" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                  d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <p class="mt-3 text-sm">No image available</p>
                    </div>
                @endif
            </div>

            {{-- Product Info --}}
            <div class="lg:w-1/2 p-8 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-4">
                        <h1 class="text-3xl font-extrabold leading-tight">{{ $product->name }}</h1>
                        <span class="shrink-0 text-xs px-3 py-1 rounded-full mt-1
                            {{ $product->stock > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                            {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                        </span>
                    </div>

                    <p class="text-3xl font-bold text-blue-600 mt-4">
                        ${{ number_format($product->price, 2) }}
                    </p>

                    <div class="mt-6 prose prose-sm text-gray-600 max-w-none">
                        @if ($product->description)
                            <p>{{ $product->description }}</p>
                        @else
                            <p class="text-gray-400 italic">No description provided.</p>
                        @endif
                    </div>
                </div>

                {{-- Meta --}}
                <div class="mt-8 border-t pt-6 space-y-3 text-sm text-gray-500">
                    <div class="flex justify-between">
                        <span>SKU / Slug</span>
                        <span class="font-mono text-gray-700">{{ $product->slug }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Stock</span>
                        <span class="font-semibold text-gray-700">{{ $product->stock }} units</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Availability</span>
                        <span class="{{ $product->is_active ? 'text-green-600' : 'text-red-500' }} font-semibold">
                            {{ $product->is_active ? 'Available' : 'Unavailable' }}
                        </span>
                    </div>
                </div>

                <a href="{{ route('catalog.index') }}"
                   class="mt-8 inline-block text-center bg-blue-600 text-white px-6 py-3 rounded-xl
                          hover:bg-blue-700 transition font-semibold">
                    ← Back to Catalog
                </a>
            </div>
        </div>
    </main>

    <footer class="text-center text-xs text-gray-400 py-8">
        &copy; {{ date('Y') }} Our Store. All rights reserved.
    </footer>

</body>
</html>
