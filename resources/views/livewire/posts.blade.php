<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">All Posts</h1>

    {{-- Success Message --}}
    @if (session()->has('message'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-3">
            {{ session('message') }}
        </div>
    @endif

    {{-- Create Form Toggle --}}
    @if ($showCreate)
        @livewire('create-post')
    @else
        <button wire:click="createNew" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded">
            + New Post
        </button>
    @endif

    {{-- Post List --}}
    <ul class="mt-5 space-y-3">
        @forelse ($posts as $post)
            <li class="border p-3 rounded shadow">
                <h2 class="font-semibold">{{ $post->title }}</h2>
                <p>{{ $post->body }}</p>
            </li>
        @empty
            <li class="text-gray-500 italic">No posts yet.</li>
        @endforelse
    </ul>
</div>
