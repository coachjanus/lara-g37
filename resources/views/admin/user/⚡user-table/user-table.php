<?php

use Livewire\Component;
use Livewire\Attributes\{Layout, Title};
use App\Models\User;
use Livewire\WithPagination;

new #[Layout('layouts::admin')] #[Title('User List')] class extends Component
{
    use WithPagination;
    public $title = 'User List';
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

    private function users()
    {
        return User::where('name', 'like', "%{$this->query}%")->orderBy($this->sortByColumn, $this->sortDirection)->paginate($this->perPage);
    }

    public function render()
    {
        return $this->view(['users' => $this->users()]);
    }
    
};