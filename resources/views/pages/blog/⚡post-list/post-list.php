<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;

use Livewire\Attributes\Url;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Computed;

new class extends Component
{
    use WithPagination;

    #[Url(as: 'q')]
    public string $search = '';

    #[Url(as: 'category')]
    public string $selectedCategory = '';

    #[Url(as: 'tag')]
    public string $selectedTag = '';

    public $tags = [];
    public $resentPosts = [];

    #[Url()]
    public $sort = 'desc';

    
    #[Url()]
    public $popular = false;

    public function setSort($sort) {
        $this->sort = ($sort === 'desc') ? 'desc' : 'asc';
    }

    public function mount() {
        $this->tags = Tag::whereHas('posts', function($query) {
            $query->published();
        })->take(10)->get();
        $this->resentPosts = Post::latest()->take(4)->get();
    }
    #[Computed()]
    public function posts() {
        return Post::published()
        ->with('user', 'categories', 'tags')
        ->when($this->activeTag, function($query){
            $query->withTag($this->tag);
        })
        ->when($this->popular, function($query){
            $query->popular();
        })
        ->when($this->search,  function($query){
            $query->where('title','like','%' . $this->search . '%')
                ->orWhere('content','like','%'. $this->search. '%')
                ->orWhere('excerpt','like','%'. $this->search. '%');
        })
        ->orderBy('updated_at', $this->sort)
        ->paginate();
    }

    #[Computed()]
    public function activeTag() {
        if ($this->tag == null || $this->tag == '') {
            return null;
        }
        return Tag::where('slug', $this->tag)->first();
    }

    public function render()
    {
        $posts = Post::with(['user','categories','tags'])
        ->where('status','published')
        ->when($this->search,  function($query){
            $query->where('title','like','%' . $this->search . '%')
                ->orWhere('content','like','%'. $this->search. '%')
                ->orWhere('excerpt','like','%'. $this->search. '%');
        })
        ->when($this->selectedCategory, function($query){
            $query->whereHas('categories',function($q){
                $q->where('slug',$this->selectedCategory);
            });
        })
        ->when($this->selectedTag, function($query){
            $query->whereHas('tags',function($q){
                $q->where('slug',$this->selectedTag);
            });
        })
        ->latest('published_at')
        ->paginate(9);

        return $this->view([
            'posts' => $posts,
            'categories' => Category::withCount('posts')->get(),
            'tags' => Tag::withCount('posts')->get(),
            'latestPosts'=>$this->resentPosts
        ])->layout('layouts::main')->title('Blog Post');

    }

    public function updatingSearch(){
        $this->resetPage();
    }

     public function updatingSelectedCategory(): void
    {
        $this->resetPage();
    }

    public function updatingSelectedTag(): void
    {
        $this->resetPage();
    }
    public function clearFilters(): void
    {
        $this->search = '';
        $this->selectedCategory = '';
        $this->selectedTag = '';
        $this->resetPage();
    }

}
