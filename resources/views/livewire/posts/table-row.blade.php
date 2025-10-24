<tr>
    <td class="border px-4 py-2">{{ $post->id }}</td>
    <td class="border px-4 py-2">{{ $post->title }}</td>
    <td class="border px-4 py-2">{{ $post->content }}</td>
    <td class="border px-4 py-2">{{ $post->author ?? 'N/A' }}</td>
    <td class="border px-4 py-2 text-center">
        <button class="bg-yellow-500 text-white px-3 py-1 rounded mr-2">Edit</button>
        <button class="bg-red-600 text-white px-3 py-1 rounded">Delete</button>
    </td>
</tr>
