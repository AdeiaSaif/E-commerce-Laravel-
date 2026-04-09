<div class="bg-blue-600 text-white py-16">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">Ready to Get Our New Stuff?</h2>
        <p class="text-xl mb-8">Subscribe to our newsletter and be the first to know about new arrivals and exclusive offers!</p>
        <form action="sendMail" method="post" class="max-w-md mx-auto flex">
            @csrf
            <input type="email" name="mail" placeholder="Enter Your Email..." class="flex-1 px-4 py-3 rounded-l-lg focus:outline-none focus:ring-2 focus:ring-blue-300" required>
            <button type="submit" class="bg-white text-blue-600 px-6 py-3 rounded-r-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-300 font-semibold">Subscribe</button>
        </form>
    </div>
</div>