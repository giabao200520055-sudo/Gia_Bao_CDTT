<x-layout-site>
    <x-slot:title>Đặt hàng</x-slot:title>

    <section class="main bg-gradient-to-br from-pink-50 via-purple-50 to-blue-50 min-h-screen py-12">
        <div class="container max-w-3xl mx-auto bg-white shadow-2xl rounded-2xl p-10 border border-gray-100">
            <h2 class="text-3xl font-bold text-center text-indigo-600 mb-8">📦 Xác nhận thông tin đặt hàng</h2>

            <form method="POST" action="{{ route('site.checkout.process') }}" class="space-y-6">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">👤 Họ tên người nhận</label>
                        <input value="{{ Auth::user()->name }}" name="name"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">📞 Số điện thoại</label>
                        <input value="{{ Auth::user()->phone }}" name="phone"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            required>
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">📧 Email</label>
                        <input value="{{ Auth::user()->email }}" type="email" name="email"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                    <div>
                        <label class="block text-gray-700 font-semibold mb-1">🏠 Địa chỉ giao hàng</label>
                        <input value="{{ Auth::user()->address }}" name="address"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-400"
                            required>
                    </div>
                </div>

                <div class="flex justify-between items-center pt-6 border-t">
                    <a href="{{ route('site.cart') }}"
                        class="inline-flex items-center px-6 py-3  bg-orange-500 text-white font-semibold rounded-lg transform hover:scale-105 transition duration-300">
                        ⬅️ Quay lại giỏ hàng
                    </a>

                    <button
                        class="bg-gradient-to-r from-indigo-500 to-purple-500 cursor-pointer text-white font-bold px-6 py-3 rounded-lg shadow-lg transform hover:scale-105 transition duration-300">
                        ✅ Xác nhận đặt hàng
                    </button>
                </div>
            </form>
        </div>
    </section>
</x-layout-site>
