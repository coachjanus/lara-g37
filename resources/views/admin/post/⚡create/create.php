<?php

use Livewire\Component;
use App\Models\{Post, Category};
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\{Layout, Title};
use App\Livewire\Forms\PostForm;
use Livewire\WithFileUploads;

new #[Layout('layouts::admin')] #[Title('Blog Post Create')]  class extends Component
{
    use WithFileUploads;

    public PostForm $form;

    public $categories = [];
    

    public function mount()
    {
        $this->categories = Category::pluck('name', 'id')->toArray();
    }

    // Validate
    public function save()
    {
        $this->validate();
        $this->form->user_id = Auth::id();
        $this->form->cover_image = $this->form->cover_image->store('posts', 'public');
        // $this->form->cover_image = "https://picsum.photos/id/12/200/300";
        $this->form->status = 'published';
        $this->form->published_at = now();
        $this->form->store();

        session()->flash('status', 'Post successfully created.');
        return $this->redirect('/admin/posts');
    }   
    
};