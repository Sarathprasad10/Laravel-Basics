<x-app-layout>
    <div class="max-w-6xl mx-auto mt-8">

        <h1 class="text-3xl font-bold mb-6 text-gray-800">Products</h1>

        {{-- Success message --}}
        @if(session()->has('success'))
            <div class="bg-green-100 border-l-4 border-green-600 text-green-800 px-4 py-3 rounded mb-5 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Create Button --}}
        <div class="mb-4 flex justify-end">
            <a href="{{ route('product.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded-lg shadow hover:bg-blue-700 active:scale-95 transition">
                + Create Product
            </a>
        </div>

        {{-- Styled Table --}}
        <div class="overflow-x-auto rounded-lg shadow">
            <table class="min-w-full border border-gray-200 bg-white">
                
                <thead class="bg-gray-100 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">ID</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Name</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Qty</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Price</th>
                        <th class="px-4 py-3 text-left font-semibold text-gray-700">Description</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700">Edit</th>
                        <th class="px-4 py-3 text-center font-semibold text-gray-700">Delete</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($products as $product)
                        <tr class="border-b hover:bg-gray-50 transition">

                            <td class="px-4 py-3">{{ $product->id }}</td>
                            <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                            <td class="px-4 py-3">{{ $product->qty }}</td>
                            <td class="px-4 py-3">{{ $product->price }}</td>
                            <td class="px-4 py-3">{{ $product->description }}</td>

                            {{-- Edit --}}
                            <td class="px-4 py-3 text-center">
                                <a href="{{ route('product.edit', $product) }}"
                                   class="text-blue-600 hover:text-blue-800 underline">
                                    Edit
                                </a>
                            </td>

                            {{-- Delete --}}
                            <td class="px-4 py-3 text-center">
                                <form 
                                    action="{{ route('product.destroy', $product) }}" 
                                    method="POST"
                                    onsubmit="return confirm('Delete this product?')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button 
                                        type="submit"
                                        class="text-red-600 hover:text-red-800 underline"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-6 text-gray-500">
                                No products available.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

    </div>
</x-app-layout>
