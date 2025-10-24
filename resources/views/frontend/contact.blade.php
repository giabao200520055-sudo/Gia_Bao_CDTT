<x-layout-site>
    <x-slot:title>Liên hệ</x-slot:title>
    <section class="main">
        <div class="container mx-auto px-4 py-8 grid grid-cols-1 md:grid-cols-2 gap-8">

            <div>
                <div class="bg-[#fe5000] text-white font-bold text-lg p-3 rounded-t-md">
                    Cửa hàng EvoTools
                </div>
                <div class="border border-[#fe5000] p-5 rounded-b-md">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <div class="flex items-center">
                            <i class="fa-solid fa-location-dot text-[#fe5000] text-2xl mr-3"></i>
                            <div>
                                <p class="font-bold">Địa chỉ</p>
                                <p class="text-gray-600">70 Lữ Gia, Phường 15, Quận 11, TP.HCM</p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <i class="fa-solid fa-clock text-[#fe5000] text-2xl mr-3"></i>
                            <div>
                                <p class="font-bold">Thời gian làm việc</p>
                                <p class="text-gray-600">8h - 22h<br>Từ thứ 2 đến Chủ Nhật</p>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <i class="fa-solid fa-phone text-[#fe5000] text-2xl mr-3"></i>
                            <div>
                                <p class="font-bold">Hotline</p>
                                <a class="text-gray-600 hover:text-[#fe5000]" href="tel:1900 6750">1900 6750</a>
                            </div>
                        </div>

                        <div class="flex items-center">
                            <i class="fa-solid fa-envelope text-[#fe5000] text-2xl mr-3"></i>
                            <div>
                                <p class="font-bold">Email</p>
                                <a class="text-gray-600 hover:text-[#fe5000]"
                                    href="mailto:support@sapo.vn">giabao@gmail.com</a>
                            </div>
                        </div>
                    </div>
                </div>


                <div class="bg-[#fe5000] text-white font-bold text-lg p-3 mt-6 rounded-t-md">
                    Liên hệ với chúng tôi
                </div>
                <div class="border border-[#fe5000] p-5 rounded-b-md">
                    <p class="text-gray-600 mb-4">
                        Nếu bạn có thắc mắc gì, có thể gửi yêu cầu cho chúng tôi, và chúng tôi sẽ liên lạc lại với bạn
                        sớm nhất có thể.
                    </p>
                    <form action="{{ route('contact.store') }}" method="post">
                        @csrf
                        <label for="name" class="block text-gray-700 font-semibold ">Họ tên</label>
                        <input name="name" id="name" value="{{ Auth::user()->name ?? '' }}" type="text"
                         class="w-full p-3 border border-gray-300 rounded-md mb-3">
                        
                        <label for="email" class="block text-gray-700 font-semibold ">Email</label>
                        <input name="email" id="email" value="{{ Auth::user()->email ?? '' }}" type="email"
                         class="w-full p-3 border border-gray-300 rounded-md mb-3">
                        
                        <label for="phone" class="block text-gray-700 font-semibold ">Số điện thoại</label>
                        <input name="phone" id="phone" value="{{ Auth::user()->phone ?? '' }}" type="text"
                         class="w-full p-3 border border-gray-300 rounded-md mb-3">

                         <label for="title" class="block text-gray-700 font-semibold ">Tiêu đề</label>
                        <input name="title" id="title"  type="text"
                         class="w-full p-3 border border-gray-300 rounded-md mb-3">

                        <label for="content" class="block text-gray-700 font-semibold ">Nội dung</label>
                        <textarea name="content" id="content" rows="4"
                         class="w-full p-3 border border-gray-300 rounded-md mb-3"></textarea>

                       
                        <button type="submit"
                            class="bg-[#fe5000] text-white px-6 py-3 rounded-md font-bold w-full hover:bg-yellow-600">
                            Gửi thông tin
                        </button>
                    </form>
                </div>
            </div>

            <!-- Map -->
            <div>
                <iframe class="w-full h-full rounded-md border border-gray-300"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3918.746392705052!2d106.77247247437344!3d10.830709789321364!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31752701a34a5d5f%3A0x30056b2fdf668565!2zQ2FvIMSQ4bqzbmcgQ8O0bmcgVGjGsMahbmcgVFAuSENN!5e0!3m2!1svi!2s!4v1740848579051!5m2!1svi!2s"
                    allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>


        </div>
    </section>
</x-layout-site>
