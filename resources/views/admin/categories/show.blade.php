<x-layouts::admin>

    <div class="w-full flex justify-between items-center mb-3 mt-1 pl-3">
        <h1 class="text-2xl font-bold">Show Category</h1>
    </div>
    <div class="w-full overflow-x-auto">
        
        <div class="mb-4">
            {{ $category->name }}
        </div>
        <div class="mb-4">
            {{ $category->slug }}
        </div>
        <div class="mb-4">
            {{ $category->description }}
        </div>
        <div class="mb-4">
            {{ $category->color }}
        </div>
        
    </div>
</x-layouts::admin>