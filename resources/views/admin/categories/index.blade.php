<x-layouts::admin>
    <div class="w-full flex justify-between items-center mb-3 mt-1 pl-3">
        <h1 class="text-2xl font-bold">Categories</h1>
    </div>
    <div class="w-full overflow-x-auto">
        <table class="w-full table-auto">
            <thead>
                <tr>
                    <th class="px-4 py-2 border">ID</th>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Color</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $category)
                <tr>
                    <td class="px-4 py-2 border">{{ $category->id }}</td>
                    <td class="px-4 py-2 border">{{ $category->name }}</td>
                    <td class="px-4 py-2 border">{{ $category->color }}</td>
                    <td class="px-4 py-2 border">
                        <a href="{{ route('categories.show', $category) }}" <button class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 border border-green-700 rounded">Show</button></a>
                        <a href="{{ route('categories.edit', $category) }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 border border-blue-700 rounded">Edit</a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this category?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-2 border border-red-700 rounded">Delete</button>  
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>


</x-layouts::admin>

