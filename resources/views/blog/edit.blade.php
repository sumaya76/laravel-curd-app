<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Update Blog') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Page Heading -->
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">✏️ Update Blog</h2>
                <a href="{{ route('blog.index') }}"
                   class="px-4 py-2 bg-gray-600 text-white text-sm font-semibold rounded-lg shadow-md hover:bg-gray-700 transition">
                    ← Back to Blogs
                </a>
            </div>

            <!-- Form Container -->
            <div class="bg-white shadow-lg rounded-lg p-6 max-w-2xl mx-auto">
                <form action="{{ route('blog.update', $blog) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <!-- Title Field -->
                    <div class="mb-4">
                        <label for="text" class="block text-sm font-medium text-gray-700">Title:</label>
                        <input type="text" id="text" name="text" value="{{ old('text', $blog->text) }}"
                               class="mt-1 p-3 w-full border border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                               placeholder="Enter title" required>
                        @error('text')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description Field -->
                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description:</label>
                        <textarea id="description" name="description" rows="4"
                                  class="mt-1 p-3 w-full border border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200"
                                  placeholder="Enter description" required>{{ old('description', $blog->description) }}</textarea>
                        @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Banner Image Preview -->
                    @if($blog->image)
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700">Current Banner Image:</label>
                            <img src="{{ asset('storage/' . $blog->image) }}"
                                 alt="Banner Image" class="w-full h-48 object-cover rounded-lg shadow-md">
                        </div>
                    @endif

                    <!-- Banner Image Upload -->
                    <div class="mb-4">
                        <label for="image" class="block text-sm font-medium text-gray-700">Upload New Banner Image:</label>
                        <input type="file" id="image" name="image"
                               class="mt-1 p-2 w-full border border-gray-300 rounded-lg shadow-sm focus:ring focus:ring-blue-200">
                        @error('image')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Submit Button -->
                    <div class="mt-6">
                        <button type="submit"
                                class="w-full bg-green-600 text-white py-3 rounded-lg font-semibold shadow-md hover:bg-green-700 transition">
                            ✅ Update Blog
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
