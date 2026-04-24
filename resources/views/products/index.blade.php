<!DOCTYPE html>
<html>
<head>
    <title>Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-5xl mx-auto bg-white p-6 rounded-xl shadow">

    <div class="flex justify-between items-center mb-4">
        <h2 class="text-2xl font-bold">Product List</h2>
        <a href="{{ route('products.create') }}" 
           class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
           + Add Product
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 mb-4 rounded">
            {{ session('success') }}
        </div>
    @endif

    <table class="w-full border">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 text-left">Name</th>
                <th class="p-2 text-left">Price</th>
                <th class="p-2 text-left">Description</th>
                <th class="p-2 text-left">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
            <tr class="border-t">
                <td class="p-2">{{ $product->name }}</td>
                <td class="p-2">Rs {{ $product->price }}</td>
                <td class="p-2">{{ $product->description }}</td>
                <td class="p-2 flex gap-2">
                    <a href="{{ route('products.edit', $product) }}"
                       class="bg-yellow-400 px-3 py-1 rounded text-white">
                        Edit
                    </a>

                    <form action="{{ route('products.destroy', $product) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="bg-red-500 px-3 py-1 rounded text-white">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4" class="text-center p-4">No products found</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>