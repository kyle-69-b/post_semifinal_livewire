<div class="p-4 bg-white rounded shadow">
    <h2 class="text-xl font-semibold mb-4">Create New Post</h2>

    @if (session()->has('message'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-3">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="save">
        <div class="mb-3">
            <label class="block font-medium mb-1">Title</label>
            <input type="text" wire:model="title" class="border p-2 w-full rounded" />
            @error('title') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="mb-3">
            <label class="block font-medium mb-1">Content</label>
            <textarea wire:model="body" class="border p-2 w-full rounded"></textarea>
            @error('body') <span class="text-red-600 text-sm">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Save
        </button>
    </form>
</div>
