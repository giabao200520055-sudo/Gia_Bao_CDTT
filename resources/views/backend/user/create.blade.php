<x-layout-admin>
    <x-slot:title>Thêm thành viên</x-slot:title>

    <form action="{{ route('user.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        <section class="py-6 bg-gradient-to-br from-yellow-100 via-orange-100 to-white">

            <!-- Header -->
            <div class="flex justify-between items-center mb-6 px-6">
                <h1 class="text-3xl font-extrabold text-orange-600 uppercase tracking-wide">
                    ✨ Thêm thành viên mới
                </h1>

                <div class="flex gap-3">
                    <button type="submit"
                        class="inline-flex items-center gap-2 text-white bg-orange-500 hover:bg-orange-600 px-5 py-2 rounded-lg font-semibold shadow">
                        <i class="fa-solid fa-floppy-disk"></i> Lưu
                    </button>

                    <a href="{{ route('user.index') }}"
                        class="inline-flex items-center gap-2 text-white bg-red-500 hover:bg-red-600 px-4 py-2 rounded-lg font-semibold shadow">
                        <i class="fa-solid fa-rotate-left"></i> Về danh sách
                    </a>
                </div>
            </div>

            <!-- Form -->
            <div class="bg-white border border-orange-200 rounded-xl shadow-xl p-8 mx-6">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8">

                    <!-- Cột trái -->
                    <div class="md:col-span-9 space-y-5">
                        @foreach (['name' => 'Họ tên', 'phone' => 'Điện thoại', 'email' => 'Email', 'address' => 'Địa chỉ'] as $field => $label)
                            <div>
                                <label for="{{ $field }}"
                                    class="block text-sm font-bold text-gray-700">{{ $label }}</label>
                                <input type="text" id="{{ $field }}" name="{{ $field }}"
                                    value="{{ old($field) }}"
                                    class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500 focus:outline-none" />
                                @error($field)
                                    <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>

                    <!-- Cột phải -->
                    <div class="md:col-span-3 space-y-5">
                        <div>
                            <label for="username" class="block text-sm font-bold text-gray-700">Tên đăng nhập</label>
                            <input type="text" id="username" name="username" value="{{ old('username') }}"
                                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500" />
                            @error('username')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="block text-sm font-bold text-gray-700">Mật khẩu</label>
                            <input type="password" id="password" name="password" value="{{ old('password') }}"
                                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500" />
                            @error('password')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="roles" class="block text-sm font-bold text-gray-700">Quyền</label>
                            <select id="roles" name="roles"
                                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500">
                                <option value="customer">Khách hàng</option>
                                <option value="admin">Quản lý</option>
                            </select>
                        </div>

                        <div>
                            <label for="avatar" class="block text-sm font-bold text-gray-800 mb-1">Ảnh đại
                                diện</label>
                            <input type="file" name="avatar" id="avatar"
                                class="w-full border border-gray-300 rounded-md p-2 shadow-sm focus:ring-2 focus:ring-orange-500" />
                            @error('avatar')
                                <div class="text-red-500 text-sm mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-sm font-bold text-gray-700">Trạng thái</label>
                            <select id="status" name="status"
                                class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-2 focus:ring-orange-500">
                                <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Chưa xuất bản</option>
                                <option value="1" {{ old('status') == 1 ? 'selected' : '' }}>Xuất bản</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </form>
</x-layout-admin>
