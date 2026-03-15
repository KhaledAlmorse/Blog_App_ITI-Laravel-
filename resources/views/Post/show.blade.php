<x-layout>
    <x-slot:title>Show Post</x-slot>

    <div class="max-w-3xl mx-auto py-8 px-4">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">Post Details</h1>
            <a href="{{ route('posts.index') }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg text-sm font-semibold text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Back to Posts
            </a>
        </div>

        <div class="space-y-8">

            {{-- Image --}}
            @if($post->imageUrl)
            <div class="rounded-2xl overflow-hidden border border-gray-200 shadow-sm">
                <img src="{{ $post->imageUrl }}" alt="{{ $post->title }}" class="w-full h-64 object-cover">
            </div>
            @endif

            {{-- Content --}}
            <section class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100">
                    <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">Content</span>
                </div>
                <div class="p-6">
                    <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ $post->title }}</h2>
                    <p class="text-gray-600 leading-relaxed text-lg">{{ $post->description }}</p>
                </div>
            </section>

            {{-- Author --}}
            <section class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                <div class="px-6 py-4 bg-gray-50/50 border-b border-gray-100">
                    <span class="text-xs font-bold text-blue-600 uppercase tracking-widest">About the Author</span>
                </div>
                <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-xs font-medium text-gray-400 uppercase">Name</label>
                        <p class="text-gray-800 font-semibold text-lg">{{ $post?->user?->name ?? 'Anonymous' }}</p>
                    </div>
                    <div>
                        <label class="text-xs font-medium text-gray-400 uppercase">Email</label>
                        <p class="text-gray-800 font-semibold">{{ $post?->user?->email }}</p>
                    </div>
                    <div class="md:col-span-2 pt-4 border-t border-gray-50">
                        <label class="text-xs font-medium text-gray-400 uppercase">Published On</label>
                        <p class="text-gray-600">
                            {{ $post?->created_at?->format('M d, Y') }}
                            <span class="text-gray-400 mx-2">•</span>
                            <span class="text-sm">{{ $post?->created_at?->format('h:i A') }}</span>
                        </p>
                    </div>
                </div>
            </section>

            {{-- Comments --}}
            <section class="mt-12">
                <div class="flex items-center justify-between mb-8">
                    <h3 class="text-xl font-bold text-gray-900">
                        Comments
                        <span class="ml-2 px-3 py-1 bg-gray-100 text-gray-500 rounded-full text-xs">{{ $post->comments->count() }}</span>
                    </h3>
                </div>

                <div class="space-y-6 mb-10">
                    @forelse($post->comments as $comment)
                    <div class="flex group">
                        <div class="flex-1 bg-white border border-gray-200 rounded-2xl px-6 py-5 shadow-sm hover:border-blue-200 transition-all">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center space-x-3">
                                    <div class="h-8 w-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600 text-xs font-bold">
                                        {{ substr($comment->user?->name ?? 'A', 0, 1) }}
                                    </div>
                                    <span class="text-sm font-bold text-gray-900">{{ $comment->user?->name ?? 'Anonymous' }}</span>
                                    <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <div class="flex items-center space-x-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <a href="{{ route('comments.edit', $comment->id) }}" class="text-xs font-bold text-gray-500 hover:text-blue-600 px-2 py-1">Edit</a>
                                    <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button class="text-xs font-bold text-gray-500 hover:text-red-600 px-2 py-1" onclick="return confirm('Delete?')">Delete</button>
                                    </form>
                                </div>
                            </div>
                            <p class="text-gray-700 leading-relaxed">{{ $comment->content }}</p>
                        </div>
                    </div>
                    @empty
                    <div class="text-center py-10 bg-gray-50 rounded-2xl border-2 border-dashed border-gray-200 text-gray-400">
                        No comments yet!
                    </div>
                    @endforelse
                </div>

                {{-- Add Comment Form --}}
                <div class="bg-blue-50/50 rounded-2xl p-6 border border-blue-100">
                    <form action="{{ route('comments.store', $post->id) }}" method="POST">
                        @csrf
                        <textarea
                        name="content"
                        rows="3"
                        class="block w-full rounded-xl border-gray-200 shadow-sm focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm p-4 transition-all resize-none"
                        placeholder="What are your thoughts?"
                        required
                        ></textarea>
                        <div class="mt-4 flex justify-end">
                            <button type="submit" class="px-6 py-2.5 bg-gray-900 text-white text-sm font-bold rounded-xl hover:bg-black transition-all active:scale-95 shadow-md">
                                Post Comment
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </div>
</x-layout>
