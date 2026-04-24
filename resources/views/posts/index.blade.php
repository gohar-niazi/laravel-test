<div class="max-w-4xl mx-auto p-6">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">All Posts</h2>

        <a href="{{ route('posts.create') }}"
           class="bg-green-600 text-white px-4 py-2 rounded">
            + Add Post
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Posts -->
    @foreach($posts as $post)
        <div class="bg-white p-4 rounded shadow mb-4">

            <!-- Title + Delete -->
            <div class="flex justify-between items-center">
                <h3 class="font-semibold text-lg">
                    {{ $post->title }}
                </h3>

                @if(auth()->user()->role == 'admin')
                    <form method="POST" action="{{ route('posts.destroy', $post->id) }}">
                        @csrf
                        @method('DELETE')

                        <button class="text-red-500 text-sm">
                            Delete
                        </button>
                    </form>
                @endif
            </div>

            <!-- Content -->
            <p class="text-gray-600 mt-2">
                {{ $post->content }}
            </p>

            <!-- Author -->
            <p class="text-xs text-gray-400 mt-2">
                By {{ $post->user->name }}
            </p>

        </div>
    @endforeach

</div>