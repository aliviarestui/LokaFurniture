<x-app-layout>

    <div class="max-w-7xl mx-auto p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">

            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                Variants - {{ $product->name }}
            </h1>

            <a href="{{ route('products.variants.create',$product->id) }}"
               class="bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2 rounded-lg shadow transition duration-200">
                + Create Variant
            </a>

        </div>

        {{-- Card --}}
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">

            <table class="w-full text-sm text-left text-gray-600 dark:text-gray-300">

                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 uppercase text-xs">

                    <tr>
                        <th class="px-6 py-4">#</th>
                        <th class="px-6 py-4">Color</th>
                        <th class="px-6 py-4">Stock</th>
                        <th class="px-6 py-4 text-center">Action</th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">

                    @forelse($variants as $index => $variant)

                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">

                            <td class="px-6 py-4 font-medium">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $variant->color }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $variant->stock }}
                            </td>

                            <td class="px-6 py-4 text-center">

                                <form action="{{ route('products.variants.destroy',[$product->id,$variant->id]) }}"
                                      method="POST"
                                      class="inline">

                                    @csrf
                                    @method('DELETE')

                                    <button onclick="return confirm('Delete this variant?')"
                                            class="px-3 py-1 bg-red-500 hover:bg-red-600 text-white rounded-md text-xs transition">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-400">
                                No variants found
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</x-app-layout>