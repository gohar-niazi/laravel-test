<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6">

<div class="max-w-xl mx-auto bg-white p-6 rounded-xl shadow">

    <h2 class="text-xl font-bold mb-4">Add Product</h2>

    <form method="POST" action="{{ route('products.store') }}">
        @csrf

        <input type="text" name="name" placeholder="Name"
               class="w-full p-2 border rounded mb-3">

        <input type="text" name="price" placeholder="Price"
               class="w-full p-2 border rounded mb-3">

        <textarea name="description" placeholder="Description"
                  class="w-full p-2 border rounded mb-3"></textarea>

        <button class="bg-blue-500 text-white px-4 py-2 rounded">
            Save
        </button>
    </form>

</div>

</body>
</html>