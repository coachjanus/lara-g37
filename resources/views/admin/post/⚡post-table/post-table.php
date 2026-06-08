<?php

use Livewire\Component;
use Livewire\Attributes\{Layout, Title};
use App\Models\Post;
use Livewire\WithPagination;

new #[Layout('layouts::admin')] #[Title('Blog Post List')]  class extends Component
{
    use WithPagination;
    public $title = 'Blog Post List';
    public $query = '';
    public $perPage = 10;

    public $sortByColumn = 'created_at';
    public $sortDirection = 'DESC';

    public function setSortFunctionality($columnName){
        if ($this->sortByColumn == $columnName) {
            $this->sortDirection = ($this->sortDirection == 'ASC') ? 'DESC' : 'ASC';
            return;
        }
        $this->sortByColumn = $columnName;
        $this->sortDirection = 'ASC';
    }

    private function posts()
    {
        return Post::with('user')->where('title', 'like', "%{$this->query}%")->orderBy($this->sortByColumn, $this->sortDirection)->paginate($this->perPage);
    }

    public function render()
    {
        return $this->view(['posts' => $this->posts()]);
    }
};