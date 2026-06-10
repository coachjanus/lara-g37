<div class="w-full flex justify-between items-center mb-3 mt-1 pl-3">
    <form wire:submit="save" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full">
        <input type="text" wire:model="title" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm
rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full mb-2" placeholder="Post Title">
        <input type="text" wire:model="excerpt" class="bg-gray-50 border border-gray-300 text-gray-900
text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full mb-2"
            placeholder="Excerpt">
        <input type="text" wire:model="content" class="bg-gray-50 border border-gray-300 text-gray-900
text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full mb-2"
            placeholder="Content">
        <select wire:model="category_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm
rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full mb-2">
            <option value="">Select Category</option>
            @foreach($categories as $id => $name)
            <option value="{{ $id }}">{{ $name }}</option>
            @endforeach
        </select>
        <button type="submit">Save</button>
    </form>
</div>