<x-layout>
    <x-slot:title>
    Edit Comment
</x-slot>

<div class="max-w-2xl mx-auto mt-12 px-4">
    <div class="mb-6">
        <a href="{{ route('posts.show', $comment->commentable_id) }}" class="text-sm text-gray-500 hover:text-blue-600 flex items-center transition-colors">
            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="15 19l-7-7 7-7"></path></svg>
            Back to Post
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
        <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
            <h2 class="text-lg font-bold text-gray-800">
                Edit Your Comment
            </h2>
        </div>

        <div class="p-6">
            <form action="{{ route('comments.update', $comment->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-6">

                    <textarea
                    id="content"
                    name="content"
                    rows="5"
                    class="w-full rounded-xl border-gray-300 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all p-4 border resize-none text-gray-700"
                    placeholder="What's on your mind?"
                    required
                    >{{ $comment->content }}</textarea>
                    @error('content')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                    <a
                    href="{{ route('posts.show', $comment->commentable_id) }}"
                    class="px-5 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-xl hover:bg-gray-200 transition-colors"
                    >
                    Cancel
                </a>

                <button
                type="submit"
                class="px-5 py-2.5 bg-blue-600 text-white text-sm font-bold rounded-xl shadow-lg shadow-blue-100 hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 transition-all active:scale-95"
                >
                Save Changes
            </button>
        </div>
    </form>
</div>
</div>
</div>
</x-layout>
