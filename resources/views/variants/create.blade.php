<x-app-layout>

    <div class="max-w-5xl mx-auto p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-6">

            <h1 class="text-3xl font-bold text-gray-800 dark:text-white">
                Create Variant - {{ $product->name }}
            </h1>

            <a href="{{ route('products.variants.index',$product->id) }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg shadow transition duration-200 text-sm">
                ← Back
            </a>

        </div>

        {{-- Card --}}
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
            <div class="p-8">

                {{-- Error --}}
                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 text-red-700 border border-red-300 rounded-lg">
                        <ul class="list-disc list-inside text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('products.variants.store',$product->id) }}"
                      method="POST">

                    @csrf

                    {{-- Color --}}
                    <div class="mb-6">

                        <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Color
                        </label>

                        <input type="text"
                               name="color"
                               value="{{ old('color') }}"
                               placeholder="Enter variant color..."
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                    </div>

                    {{-- Stock --}}
                    <div class="mb-8">

                        <label class="block mb-2 text-sm font-semibold text-gray-700 dark:text-gray-300">
                            Stock
                        </label>

                        <input type="number"
                               name="stock"
                               value="{{ old('stock') }}"
                               placeholder="Enter stock quantity..."
                               class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none dark:bg-gray-700 dark:border-gray-600 dark:text-white">

                    </div>

                    {{-- Buttons --}}
                    <div class="flex justify-end gap-3">

                        <a href="{{ route('products.variants.index',$product->id) }}"
                           class="bg-gray-400 hover:bg-gray-500 text-white px-5 py-2 rounded-lg text-sm">
                            Cancel
                        </a>

                        <button type="submit"
                                class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2 rounded-lg font-semibold shadow transition text-sm">
                            Save Variant
                        </button>

                    </div>

                </form>

            </div>
        </div>

    </div>

</x-app-layout>