<x-app-layout>
    <div class="max-w-xl mx-auto mt-8 bg-white p-6 rounded-xl shadow-lg">

        <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Product</h1>

        {{-- Show validation errors --}}
        @if($errors->any())
            <div class="mb-4 bg-red-100 border-l-4 border-red-500 text-red-700 p-4 rounded">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('product.update', ['product' => $product]) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Name --}}
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Name</label>
                <input 
                    type="text"
                    name="name"
                    class="border-gray-300 rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Enter product name"
                    value="{{ old('name', $product->name) }}"
                >
            </div>

            {{-- Quantity --}}
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Quantity</label>
                <input 
                    type="number"
                    name="qty"
                    class="border-gray-300 rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Enter quantity"
                    value="{{ old('qty', $product->qty) }}"
                >
            </div>

            {{-- Price --}}
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Price</label>
                <input 
                    type="number"
                    name="price"
                    class="border-gray-300 rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Enter price"
                    value="{{ old('price', $product->price) }}"
                >
            </div>

            {{-- Description --}}
            <div>
                <label class="block font-semibold text-gray-700 mb-1">Description</label>
                <textarea
                    name="description"
                    rows="3"
                    class="border-gray-300 rounded-lg p-2 w-full focus:ring-2 focus:ring-blue-500 focus:outline-none"
                    placeholder="Enter description"
                >{{ old('description', $product->description) }}</textarea>
            </div>

            {{-- Submit --}}
            <button 
                type="submit" 
                class="w-full bg-blue-600 text-white py-2 rounded-lg shadow hover:bg-blue-700 active:scale-95 transition"
            >
                Update Product
            </button>
        </form>

    </div>
</x-app-layout>
