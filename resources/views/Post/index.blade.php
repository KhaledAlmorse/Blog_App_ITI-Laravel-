<x-layout>
    <x-slot:title>
    Posts
</x-slot>

<div class="flex items-center justify-end gap-3 p-4">
    <form action="{{ route('posts.prune') }}" method="POST" class="inline"
    onsubmit="return confirm('Are you sure you want to prune posts older than 2 years?');">
    @csrf
    <button type="submit" class="text-sm font-semibold text-red-600 hover:text-red-700 hover:bg-red-50 px-3 py-2 rounded-md transition-colors duration-200">
        Prune Old Posts
    </button>
</form>

<a href="{{ route('posts.create') }}"
class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-lg font-semibold text-sm text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
<svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
</svg>
Create Post
</a>
</div>

@if(session('success'))
<div class="mx-4 mb-4 px-4 py-3 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
    {{ session('success') }}
</div>
@endif

<div class="mt-2 rounded-lg border border-blue-300">
    <div class="rounded-t-lg">
        <table class="min-w-full divide-y-2 divide-gray-200 bg-white text-sm">
            <thead class="text-left">
                <tr>
                    <th class="px-4 py-2 font-medium whitespace-nowrap text-gray-900">Id</th>
                    <th class="px-4 py-2 font-medium whitespace-nowrap text-gray-900">Image</th>
                    <th class="px-4 py-2 font-medium whitespace-nowrap text-gray-900">Title</th>
                    <th class="px-4 py-2 font-medium whitespace-nowrap text-gray-900">Slug</th>
                    <th class="px-4 py-2 font-medium whitespace-nowrap text-gray-900">Created By</th>
                    <th class="px-4 py-2 font-medium whitespace-nowrap text-gray-900">Created At</th>
                    <th class="px-4 py-2 font-medium whitespace-nowrap text-gray-900">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @foreach($posts as $post)
                <tr class="{{ $post->trashed() ? 'bg-red-50' : '' }}">
                    <td class="px-4 py-2 font-medium whitespace-nowrap text-gray-900">{{ $post->id }}</td>

                    <td class="px-4 py-2 whitespace-nowrap">
                        @if($post->image)
                        <img src="{{ $post->imageUrl }}" alt="post image" class="h-10 w-10 rounded-lg object-cover">
                        @else
                        <span class="text-gray-400 text-xs">No image</span>
                        @endif
                    </td>

                    <td class="px-4 py-2 whitespace-nowrap text-gray-700">{{ $post->title }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-gray-700">{{ $post->slug }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-gray-700">{{ $post?->user?->name }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-gray-700">{{ $post->created_at->format('l jS \of F Y h:i:s A') }}</td>
                    <td class="px-4 py-2 whitespace-nowrap text-gray-700 space-x-2">

                        <a href="{{ route('posts.show', $post->id) }}">
                            <x-button type="primary">View</x-button>
                        </a>

                        @if(!$post->trashed())
                        <a href="{{ route('posts.edit', $post->id) }}">
                            <x-button type="secondary">Edit</x-button>
                        </a>
                        @endif

                        @if($post->trashed())
                        <form action="{{ route('posts.restore', $post->id) }}" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="bg-green-500 text-white px-3 py-1 rounded">
                                Restore
                            </button>
                        </form>
                        @else
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this post?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded">
                                Delete
                            </button>
                        </form>
                        @endif

                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="rounded-b-lg border-t border-gray-200 px-4 py-2">
        {{ $posts->links() }}
    </div>
</div>
</x-layout>
