{{-- filepath: c:\xampp\htdocs\NguyenVinhSon_Lar\resources\views\backend\user\trash.blade.php --}}
<x-layout-admin>
    <x-slot:title>Thùng rác thành viên</x-slot:title>

    <section class="py-6 bg-gradient-to-br from-red-50 to-white min-h-screen">
        <div class="flex items-center justify-between mb-6 px-6">
            <h1 class="text-3xl font-extrabold text-red-700 uppercase tracking-wider drop-shadow-md">
                🗑️ Thùng rác thành viên
            </h1>
            <a href="{{ route('user.index') }}"
                class="inline-flex items-center gap-2 bg-cyan-600 hover:bg-cyan-700 text-white px-5 py-2 rounded-lg shadow transition font-semibold">
                <i class="fa-solid fa-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="mx-6 overflow-x-auto bg-white border border-gray-200 shadow-md rounded-lg">
            <table class="w-full table-auto border-collapse">
                <thead class="bg-red-600 text-white text-sm uppercase">
                    <tr>
                        <th class="py-3 px-4 border border-red-200 text-center">#</th>
                        <th class="py-3 px-4 border border-red-200">ẢNH ĐẠI DIỆN</th>
                        <th class="py-3 px-4 border border-red-200">TÊN THÀNH VIÊN</th>
                        <th class="py-3 px-4 border border-red-200">điện thoại</th>
                        <th class="py-3 px-4 border border-red-200">địa chỉ</th>
                        <th class="py-3 px-4 border border-red-200">EMAIL</th>
                        <th class="py-3 px-4 border border-red-200">CHỨC NĂNG</th>
                        <th class="py-3 px-4 border border-red-200">id</th>

                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @foreach ($list as $user)
                        <tr class="hover:bg-gray-50 transition text-center">
                            <td class="py-3 px-4 border border-gray-300">
                                <input type="checkbox" class="rounded" />
                            </td>

                            <td class="py-3 px-4 border border-gray-300">
                                <img src="{{ asset('assets/image/user/' . $user->avatar) }}"
                                    class="w-12 h-12 object-cover rounded-full mx-auto shadow" />
                            </td>
                            <td class="py-3 px-4 border border-gray-300">{{ $user->name }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $user->phone }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $user->address }}</td>
                            <td class="py-3 px-4 border border-gray-300">{{ $user->email }}</td>
                            <td class="py-3 px-4 border border-gray-300">
                                <div class="flex justify-center gap-2">
                                  

                                    <a href="{{ route('user.restore', ['user' => $user->id]) }}" title="Khôi phục ">
                                        <i class="fa-solid fa-trash-can-arrow-up text-xl text-green-500"></i>
                                    </a>

                                    <form action="{{ route('user.destroy', $user->id) }}" method="POST"
                                          class="inline-block btn-delete" data-title="Xóa vĩnh viễn">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Xóa vĩnh viễn">
                                            <i class="fa fa-trash text-xl cursor-pointer text-red-500"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            <td class="py-3 px-4 border border-gray-300">{{ $user->id }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="p-4">
            {{ $list->links() }}
        </div>
    </section>
</x-layout-admin>
