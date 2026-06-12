<?php

use Livewire\Component;
use App\Models\{Post, Category};
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\{Layout, Title};
use App\Livewire\Forms\PostForm;

new #[Layout('layouts::admin')] #[Title('Blog Post Update')]  class extends Component
{
    public PostForm $form;

    public $categories = [];
    
    public function mount(Post $post)
    {
        $this->form->setPost($post);
        $this->categories = Category::pluck('name', 'id')->toArray();
        
    }

    // Validate
    public function save()
    {
        $this->validate();
        $this->form->user_id = Auth::id();
        $this->form->cover_image = "https://picsum.photos/id/13/200/300";
       
        $this->form->update();

        session()->flash('status', 'Post successfully updated.');
        return $this->redirect('/admin/posts'); 
    }
};