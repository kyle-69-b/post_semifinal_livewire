<div class="p-6">
    <h2 class="text-2xl font-bold mb-4">Posts</h2>

    {{-- Success Message --}}
    @if (session()->has('message'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    {{-- Create or Edit Form --}}
    @if ($showCreate)
        <div class="bg-gray-50 p-4 rounded shadow">
            <form wire:submit.prevent="{{ $showEdit ? 'update' : 'save' }}">
                <div class="mb-3">
                    <label class="block font-medium">Title</label>
                    <input type="text" wire:model="title" class="w-full border rounded p-2">
                    @error('title') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="block font-medium">Content</label>
                    <textarea wire:model="body" class="w-full border rounded p-2"></textarea>
                    @error('body') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex gap-2">
                    <button type="submit"
                        class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                        {{ $showEdit ? 'Update' : 'Save' }}
                    </button>
                    <button type="button" wire:click="cancel"
                        class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    @else
        <div class="flex justify-end mb-3">
            <button wire:click="createNew" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                + New Post
            </button>
        </div>

        {{-- Posts Table --}}
        <div class="overflow-x-auto">
            <table class="w-full border-collapse border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border px-4 py-2">#</th>
                        <th class="border px-4 py-2">Title</th>
                        <th class="border px-4 py-2">Content</th>
                        <th class="border px-4 py-2">Author</th>
                        <th class="border px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($posts as $post)
                        <tr>
                            <td class="border px-4 py-2">{{ $post->id }}</td>
                            <td class="border px-4 py-2">{{ $post->title }}</td>
                            <td class="border px-4 py-2">{{ $post->content }}</td>
                            <td class="border px-4 py-2">{{ $post->author ?? 'Guest' }}</td>
                            <td class="border px-4 py-2 text-center">
                                <button
    wire:click="edit({{ $post->id }})"
    class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700"
    style="background-color:#2563EB; color:white; padding:0.25rem 0.75rem; border-radius:0.375rem; border:none; cursor:pointer;"
>
    Edit
</button>

<button
    wire:click="delete({{ $post->id }})"
    onclick="return confirm('Are you sure you want to delete this post?')"
    class="bg-red-600 text-white px-3 py-1 rounded hover:bg-red-700"
    style="background-color:#DC2626; color:white; padding:0.25rem 0.75rem; border-radius:0.375rem; border:none; cursor:pointer;"
>
    Delete
</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="border px-4 py-2 text-center text-gray-500 italic">
                                No posts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
