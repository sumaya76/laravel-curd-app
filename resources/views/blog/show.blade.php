<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Blog Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Heading -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">📖 Blog Details</h2>
                <a href="{{ route('blog.index') }}" class="px-4 py-2 bg-gray-600 text-white text-sm font-semibold rounded-lg shadow-md hover:bg-gray-700 transition">
                    ← Back to Blogs
                </a>
            </div>

            <!-- Blog Details Card -->
            <div class="bg-white shadow-lg rounded-lg p-6 max-w-2xl mx-auto">
                <!-- Banner Image -->
                @if($blog->image)
                    <div class="mb-6">
                        <img src="{{ asset('storage/' . $blog->image) }}"
                             alt="Banner Image" class="w-full h-60 object-cover rounded-lg shadow-md">
                    </div>
                @endif

                <!-- Title -->
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-700">📌 Title:</h3>
                    <p class="text-gray-900 bg-gray-100 p-3 rounded-lg shadow-sm">{{ $blog->text }}</p>
                </div>

                <!-- Description -->
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-700">📝 Description:</h3>
                    <p class="text-gray-900 bg-gray-100 p-3 rounded-lg shadow-sm">{{ $blog->description }}</p>
                </div>

                <!-- Created At -->
                <div class="mb-4">
                    <h3 class="text-lg font-semibold text-gray-700">📅 Created At:</h3>
                    <p class="text-gray-900 bg-gray-100 p-3 rounded-lg shadow-sm">{{ $blog->created_at->format('F j, Y, g:i A') }}</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex justify-end space-x-6 mt-6">
                    <a href="{{ route('blog.edit', $blog) }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-semibold rounded-lg shadow-md hover:bg-blue-700 transition">
                        ✏️ Edit Blog
                    </a>
                    <form action="{{ route('blog.destroy', $blog) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog?')" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2 bg-red-600 text-white text-sm font-semibold rounded-lg shadow-md hover:bg-red-700 transition">
                            🗑 Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
