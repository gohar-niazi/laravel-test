<!DOCTYPE html>
<html>
<head>
    <title>Edit Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h2 class="text-xl font-bold mb-4">Edit Product</h2>

    <form method="POST" action="{{ route('products.update', $product) }}">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $product->name }}"
               class="w-full p-2 border rounded mb-3">

        <input type="text" name="price" value="{{ $product->price }}"
               class="w-full p-2 border rounded mb-3">

        <textarea name="description"
                  class="w-full p-2 border rounded mb-3">{{ $product->description }}</textarea>

        <button class="bg-green-500 text-white px-4 py-2 rounded">
            Update
        </button>
    </form>

</div>

</body>
</html>