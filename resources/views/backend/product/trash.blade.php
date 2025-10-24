<x-layout-admin>
    <x-slot:title>🗑️ Thùng rác sản phẩm</x-slot:title>

    <section class="py-6 bg-gradient-to-br from-gray-50 via-white to-green-100 min-h-screen">

        <!-- Header -->
        <div class="flex items-center justify-between mb-6 px-6">
            <h1 class="text-3xl font-extrabold text-green-700 uppercase tracking-wide">
                🗃️ Thùng rác sản phẩm
            </h1>

            <a href="{{ route('product.index') }}"
               class="text-lg bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg flex items-center transition">
                <i class="fa-solid fa-rotate-left mr-2"></i> Về danh sách
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto bg-white border border-green-200 shadow-xl rounded-xl mx-6">
            @if ($list->isEmpty())
                <p class="text-center py-20 text-gray-800 text-xl font-medium">Thùng rác trống</p>
            @else
                <table class="w-full table-auto border-collapse">
                    <thead class="bg-green-600 text-white text-sm uppercase">
                        <tr class="text-center">
                            <th class="py-3 px-4 border border-green-200">#</th>
                            <th class="py-3 px-4 border border-green-200">Hình</th>
                            <th class="py-3 px-4 border border-green-200">Tên sản phẩm</th>
                            <th class="py-3 px-4 border border-green-200">Danh mục</th>
                            <th class="py-3 px-4 border border-green-200">Thương hiệu</th>
                            <th class="py-3 px-4 border border-green-200">Chức năng</th>
                            <th class="py-3 px-4 border border-green-200">ID</th>
                        </tr>
                    </thead>

                    <tbody class="text-gray-700">
                        @foreach ($list as $item)
                            <tr class="hover:bg-green-50 transition text-center">
                                <td class="py-3 px-4 border border-gray-300">
                                    <input type="checkbox" class="rounded" />
                                </td>

                                <td class="py-3 px-4 border border-gray-300">
                                    <img src="{{ asset('assets/image/product/' . $item->thumbnail) }}"
                                         class="w-20 h-20 object-cover rounded-md mx-auto border border-green-200 shadow-sm"
                                         alt="{{ $item->thumbnail }}">
                                </td>

                                <td class="py-3 px-4 border border-gray-300 font-semibold">{{ $item->name }}</td>
                                <td class="py-3 px-4 border border-gray-300">{{ $item->category_name }}</td>
                                <td class="py-3 px-4 border border-gray-300">{{ $item->brand_name }}</td>

                                <td class="py-3 px-4 border border-gray-300">
                                    <div class="flex justify-center gap-2">
                                       

                                        <a href="{{ route('product.restore', ['product' => $item->id]) }}" title="Khôi phục sản phẩm">
                                            <i class="fa-solid fa-trash-can-arrow-up text-xl text-green-500"></i>
                                        </a>

                                        <form action="{{ route('product.destroy', $item->id) }}" method="POST"
                                              class="inline-block btn-delete" data-title="Xóa vĩnh viễn">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Xóa vĩnh viễn">
                                                <i class="fa fa-trash text-xl text-red-500"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                                <td class="py-3 px-4 border border-gray-300">{{ $item->id }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <div class="p-4">
                {{ $list->links() }}
            </div>
        </div>
    </section>
</x-layout-admin>
