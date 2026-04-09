<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $info->title }} - E-Commerce</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<body class="bg-gray-50">
    <x-navbar />

    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2">
                <!-- Product Image -->
                <div class="p-8 bg-gray-50 flex items-center justify-center">
                    <img src="{{ asset('storage/public/'.$info->image) }}" alt="{{ $info->title }}" class="max-w-full h-auto rounded-lg shadow-md hover:scale-105 transition-transform duration-300">
                </div>

                <!-- Product Details -->
                <div class="p-8">
                    <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $info->title }}</h1>
                    <p class="text-gray-600 mb-4">Category: <span class="font-semibold">{{ $info->ctg }}</span></p>
                    <div class="text-3xl font-bold text-blue-600 mb-6">Rs. {{ $info->price }}</div>
                    <p class="text-gray-700 leading-relaxed mb-6">{{ $info->desc }}</p>

                    <form action="/add_to_cart" method="post" class="space-y-4">
                        @csrf
                        <div class="flex items-center space-x-4">
                            <label for="qty" class="text-gray-700 font-medium">Quantity:</label>
                            <input type="number" id="qty" name="qty" value="1" min="1" class="w-20 px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>

                        <input type="hidden" value="{{ $info->id }}" name="id">
                        <input type="hidden" value="{{ $info->title }}" name="title">
                        <input type="hidden" value="{{ $info->ctg }}" name="ctg">
                        <input type="hidden" value="{{ $info->price }}" name="price">
                        <input type="hidden" value="{{ $info->desc }}" name="desc">
                        <input type="hidden" value="{{ $info->image }}" name="image">

                        <button type="submit" class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 font-semibold text-lg transition duration-300 flex items-center justify-center">
                            <i class="fas fa-shopping-cart mr-2"></i>
                            Add to Cart
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <x-footer />
</body>
</html>