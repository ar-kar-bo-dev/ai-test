<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Catalog</title>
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

    {{-- Hero --}}
    <section class="bg-blue-600 text-white py-16 px-6 text-center">
        <h1 class="text-4xl font-extrabold mb-3">Explore Our Products</h1>
        <p class="text-blue-100 text-lg max-w-xl mx-auto">
            Discover our full range of quality products, handpicked just for you.
        </p>
    </section>

    {{-- Catalog Grid --}}
    <main class="max-w-6xl mx-auto px-6 py-12">

        @if ($products->isEmpty())
            <div class="text-center text-gray-400 py-24">
                <p class="text-2xl font-semibold">No products available yet.</p>
                <p class="mt-2 text-sm">Check back soon!</p>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($products as $product)
                    <a href="{{ route('catalog.show', $product->slug) }}"
                       class="group bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden flex flex-col">

                        {{-- Product Image --}}
                        <div class="overflow-hidden bg-gray-100 h-56">
                            @if ($product->image)
                                <img src="{{ Storage::url($product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-300">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16" fill="none"
                                         viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            @endif
                        </div>

                        {{-- Card Body --}}
                        <div class="p-5 flex flex-col flex-1">
                            <h2 class="text-lg font-semibold group-hover:text-blue-600 transition-colors line-clamp-1">
                                {{ $product->name }}
                            </h2>

                            <p class="text-sm text-gray-500 mt-2 line-clamp-2 flex-1">
                                {{ $product->description ?? 'No description available.' }}
                            </p>

                            <div class="mt-4 flex items-center justify-between">
                                <span class="text-blue-600 font-bold text-lg">
                                    ${{ number_format($product->price, 2) }}
                                </span>
                                <span class="text-xs px-2 py-1 rounded-full
                                    {{ $product->stock > 0 ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-600' }}">
                                    {{ $product->stock > 0 ? 'In Stock' : 'Out of Stock' }}
                                </span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @endif
    </main>

    <footer class="text-center text-xs text-gray-400 py-8">
        &copy; {{ date('Y') }} Our Store. All rights reserved.
    </footer>

</body>
</html>
