<x-layout-site>
    <x-slot:title>Giỏ hàng</x-slot:title>


    <section class="main">
        {{-- <pre>@json($cart, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)</pre> --}}



        <div class="container mx-auto py-8 max-w-7xl z-100">
            <h1 class="text-2xl font-bold mb-5">🛒 Giỏ hàng</h1>

            @if ($cart == null)
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                    <strong class="font-bold">Giỏ hàng trống!</strong>
                    <span class="block sm:inline">Bạn chưa có sản phẩm nào trong giỏ hàng.</span>
                </div>

                <div class="text-center">
                    <a href="{{ route('site.home') }}"
                        class="inline-flex  bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg shadow font-semibold">
                        Tiếp tục mua sắm
                    </a>
                </div>
            @else
                <div class="overflow-auto">
                    <table class="min-w-full border border-gray-200 bg-[#e3f6f5]">
                        <thead class="bg-red-700 text-white">
                            <tr>
                                <th class="p-3">#</th>
                                <th class="p-3">Hình</th>
                                <th class="p-3">Sản phẩm</th>
                                <th class="p-3">Giá</th>
                                <th class="p-3">Số lượng</th>
                                <th class="p-3">Thành tiền</th>
                                <th class="p-3">Xoá</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $num = 0;

                            @endphp
                            @forelse ($cart as $index => $item)
                                <tr class="text-center border-t bg-white">
                                    <td class="p-3">{{ $num += 1 }}</td>
                                    <td class="p-3">
                                        <img src="{{ asset('assets/image/product/' . $item['thumbnail']) }}"
                                            class="w-24 h-24  mx-auto">
                                    </td>
                                    <td class="p-3 font-semibold">{{ $item['name'] }}</td>
                                    <td class="p-3 text-red-600 font-bold">
                                        {{ number_format($item['price'], 0, ',', '.') }} đ
                                    </td>
                                    <td class="p-3">
                                        <form action="{{ route('site.cart.update') }}" method="POST"
                                            class="flex justify-center items-center gap-2">
                                            @csrf
                                            <button type="button"
                                                class="btn-update-qty cursor-pointer w-8 h-8 flex justify-center items-center  text-white rounded-full  "
                                                data-id="{{ $index }}" data-qty="{{ $item['qty'] - 1 }}">
                                                <img class="w-6 h-6 cursor-pointer hover:scale-110"
                                                    src="{{ asset('assets/image/icon/minus.png') }}" alt="">
                                            </button>
                                            <span
                                                class="w-10 text-center text-lg font-semibold">{{ $item['qty'] }}</span>
                                            <button type="button"
                                                class="btn-update-qty cursor-pointer w-8 h-8 flex justify-center items-center  text-white rounded-full  "
                                                data-id="{{ $index }}" data-qty="{{ $item['qty'] + 1 }}">
                                                <img class="w-6 h-6 cursor-pointer hover:scale-110"
                                                    src="{{ asset('assets/image/icon/plus.png') }}" alt="">
                                            </button>
                                        </form>
                                    </td>

                                    <td class="p-3 font-bold text-red-600">
                                        {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }} đ
                                    </td>
                                    <td class="p-3">
                                        <form action="{{ route('site.cart.remove', ['id' => $index]) }}"
                                            method="POST">
                                            @csrf
                                            <button
                                                class="w-8 h-8 text-xl cursor-pointer transform hover:scale-125 transition duration-300 
                                        text-white bg-white hover:bg-white   rounded-full flex justify-center items-center">
                                                🗑️
                                            </button>

                                           

                                        </form>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center p-5">Giỏ hàng trống.</td>
                                </tr>
                            @endforelse
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="5" class="text-right font-semibold p-3">Tổng cộng:</td>
                                <td colspan="2" class="font-bold p-3 text-red-600">
                                    {{ number_format($total, 0, ',', '.') }} đ
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="mt-6 text-right">
                    <button onclick="toggleCheckoutForm()" type="button"
                        class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-6 rounded cursor-pointer">
                        ✅ Đặt hàng
                    </button>
                </div>

            @endif







            <div id="checkout-form" class="hidden mt-10">
                <div class="bg-white p-8 rounded-2xl shadow-2xl shadow- shadow-amber-500 border border-gray-200">
                    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
                        📦 <span>Xác nhận thông tin đặt hàng</span>
                    </h3>

                    <form method="POST" action="{{ route('site.checkout.process') }}">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">👀 Họ tên người nhận</label>
                                <input value="{{ Auth::user()->name ?? '' }}" name="name"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                @error('name')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">📞 Số điện thoại</label>
                                <input value="{{ Auth::user()->phone ?? '' }}" name="phone"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                @error('phone')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2">📧 Email</label>
                                <input value="{{ Auth::user()->email ?? '' }}" type="email" name="email"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                @error('email')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-gray-700 font-semibold mb-2"> <img
                                        class="w-6 inline h-6 cursor-pointer hover:scale-110"
                                        src="{{ asset('assets/image/icon/location.png') }}" alt=""> Địa chỉ
                                    giao hàng</label>
                                <input value="{{ Auth::user()->address ?? '' }}" name="address"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400">
                                @error('address')
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-6">
                            <label class="block text-gray-700 font-semibold mb-2">🗒️ Ghi chú</label>
                            <textarea name="note" rows="3"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
                                placeholder="Thêm lời nhắn cho shop"></textarea>
                        </div>

                        <div class="flex justify-end items-center gap-4 mt-8">
                            <button type="button" onclick="toggleCheckoutForm()"
                                class="cursor-pointer  bg-gray-400 hover:bg-gray-500 text-white px-6 py-2 rounded-lg font-medium border border-gray-300 shadow-sm transition-all">
                                ❌ Hủy
                            </button>

                            <button type="submit"
                                class="bg-blue-600 cursor-pointer hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-semibold shadow-md transition-all">
                                ✅ Xác nhận đặt hàng
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div id="checkout-form" class="{{ $errors->any() ? '' : 'hidden' }} mt-10">


            </div>
    </section>

    <audio id="remove-sound" src="{{ asset('assets/sound/click.wav') }}"></audio>

</x-layout-site>

@if ($errors->any())
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const form = document.getElementById("checkout-form");
            if (form) {
                form.classList.remove("hidden");
            }
        });
    </script>
@endif


<script>
   function toggleCheckoutForm() {
    if (!isLoggedIn) {
        // Trước khi chuyển, lưu lại đường dẫn vào localStorage (tạm)
        localStorage.setItem("backTo", window.location.href);
        window.location.href = "{{ route('site.login') }}";
        return;
    }

    const form = document.getElementById("checkout-form");
    form.classList.toggle("hidden");
}

</script>




<script>
    document.addEventListener('DOMContentLoaded', function() {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        document.querySelectorAll('.btn-update-qty').forEach(button => {
            button.addEventListener('click', function() {
                const productId = this.dataset.id;
                const qty = parseInt(this.dataset.qty);

                if (qty < 1) {
                    toastr.warning("Số lượng tối thiểu là 1");
                    return;
                }

                fetch("{{ route('site.cart.update') }}", {
                        method: "POST",
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token
                        },
                        body: JSON.stringify({
                            product_id: productId,
                            qty: qty
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.status === 'success') {
                            location.reload(); // reload lại để cập nhật UI và tổng tiền
                        } else {
                            toastr.error("Cập nhật thất bại!");
                        }
                    })
                    .catch(err => {
                        toastr.error("Lỗi server khi cập nhật giỏ hàng");
                        console.error(err);
                    });
            });
        });
    });
</script>


<script>
    const isLoggedIn = {{ Auth::check() ? 'true' : 'false' }};
</script>


@if(session('success'))
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const audio = document.getElementById('remove-sound');
        audio.play();
    });
</script>
@endif