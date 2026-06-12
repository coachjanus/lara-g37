<div class="w-full flex justify-between items-center mb-3 mt-1 pl-3">
    <form wire:submit="save" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg
focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full">
        <input type="text" wire:model="form.title" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm
rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full mb-2" placeholder="Post Title">
        <div>@error('form.title') <span class="error">{{ $message }}</span> @enderror</div>
        <input type="text" wire:model="form.excerpt" class="bg-gray-50 border border-gray-300 text-gray-900
text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full mb-2" placeholder="Excerpt">
        <div>@error('form.excerpt') <span class="error">{{ $message }}</span> @enderror</div>
        <input type="text" wire:model="form.content" class="bg-gray-50 border border-gray-300 text-gray-900
text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full mb-2" placeholder="Content">
        <div>@error('form.content') <span class="error">{{ $message }}</span> @enderror</div>
        <select wire:model="form.category_id" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm
rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full mb-2">
            <option value="">Select Category</option>
            @foreach($categories as $id => $name)
            <option value="{{ $id }}">{{ $name }}</option>
            @endforeach
        </select>
        <div>@error('form.category_id') <span class="error">{{ $message }}</span> @enderror</div>

        <input type="file" wire:model="form.cover_image" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block p-2.5 w-full mb-2">
        @error('form.cover_image.*') <span class="error">{{ $message }}</span> @enderror

        <br>
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
            Save
        </button>
    </form>
</div>