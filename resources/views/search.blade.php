
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search Results - E-Commerce</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50">
    <x-navbar />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col lg:flex-row gap-8">
            <!-- Filter Sidebar -->
            <div class="lg:w-1/4">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <h2 class="text-xl font-semibold mb-4">Filter Results</h2>
                    <form action="search_by_filter" method="post">
                        @csrf
                        <input type="hidden" name="keyword" value="{{ $key }}">
                        <div class="mb-4">
                            <label for="ctg_filter" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select name="ctg_filter" id="ctg_filter" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                                <option value="clothes">Clothes</option>
                                <option value="Electronics">Electronics</option>
                                <option value="Health">Health</option>
                                <option value="Food">Food</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            Apply Filter
                        </button>
                    </form>
                </div>
            </div>

            <!-- Search Results -->
            <div class="lg:w-3/4">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-gray-900">Search Results for "{{ $key }}"</h1>
                    <p class="text-gray-600 mt-2">{{ $products->count() }} products found</p>
                </div>

                @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($products as $product)
                    <a href="{{URL::to('display/'.$product->id)}}" class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition duration-300">
                        <img src="{{ asset('storage/public/' . $product->image) }}" alt="{{ $product->title }}" class="w-full h-48 object-cover">
                        <div class="p-4">
                            <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $product->title }}</h3>
                            <p class="text-blue-600 font-bold text-xl">Rs. {{ $product->price }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
                @else
                <div class="bg-white p-8 rounded-lg shadow-md text-center">
                    <i class="fas fa-search text-6xl text-gray-300 mb-4"></i>
                    <h2 class="text-2xl font-semibold text-gray-900 mb-4">No products found</h2>
                    <p class="text-gray-600 mb-6">Try adjusting your search terms or browse our categories.</p>
                    <a href="/shop" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 transition duration-300">
                        Browse All Products
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <x-mail />
    <x-footer />
</body>
</html>