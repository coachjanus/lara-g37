<div class="">
    <h2 class="text-2xl font-bold mb-4">Recent Posts</h2>
    <div class="w-full flex justify-between items-center mb-3 mt-1 pl-3">
        <input type="text" wire:model.live="query" placeholder="Search posts..." class="bg-gray-50 border
border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5">
        <label class="block mb-2 text-sm font-medium text-gray-900">Per Page:
            <select class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
focus:ring-blue-500 focus:border-blue-500 block p-2.5" wire:model.live="perPage">
                <option value="5">5</option>
                <option value="7">7</option>
                <option value="10">10</option>
                <option value="20">20</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
        </label>
    </div>
    <table class="w-full table-auto">
        <thead>
            <tr>
                <th class="px-4 py-2 border" wire:click="setSortFunctionality('title')">
                    <button class="flex items-center ml-1">
                        Post Title
                        @if ($sortByColumn != 'title')
                        <x-buttons.up-down />
                        @elseif($sortDirection == 'ASC')
                        <x-buttons.up />
                        @else
                        <x-buttons.down />
                        @endif
                    </button>
                </th>
                <th class="px-4 py-2 border" wire:click="setSortFunctionality('user.name')">
                    <button class="flex items-center ml-1">
                        Author
                        @if ($sortByColumn != 'user.name')
                        <x-buttons.up-down />
                        @elseif($sortDirection == 'ASC')
                        <x-buttons.up />
                        @else
                        <x-buttons.down />
                        @endif
                    </button>
                </th>
                <th class="px-4 py-2 border" wire:click="setSortFunctionality('created_at')">
                    <button class="flex items-center ml-1">
                        Created At
                        @if ($sortByColumn != 'created_at')
                        <x-buttons.up-down />
                        @elseif($sortDirection == 'ASC')
                        <x-buttons.up />
                        @else
                        <x-buttons.down />
                        @endif
                    </button>
                </th>
                <th class="px-4 py-2 border">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($posts as $post)
            <tr>
                <td class="px-4 py-2 border">{{ $post->title }}</td>
                <td class="px-4 py-2 border">{{ $post->user->name }}</td>
                <td class="px-4 py-2 border">{{ $post->created_at->format('Y-m-d') }}</td>
                <td class="px-4 py-2 border">
                    <a href="{{ route('admin.posts.edit', $post) }}" class="text-blue-500 hover:text-blue-700">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $posts->links() }}
</div>