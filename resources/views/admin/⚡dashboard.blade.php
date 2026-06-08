<?php

use Livewire\Component;
use Livewire\Attributes\{Layout, Title};

new #[Layout('layouts::admin')] #[Title('Blog Post Management')]  class extends Component
{
    public $title = 'Blog Post Management';
};
?>

<div>
    <h1>{{ $title }}</h1>
    {{-- If you do not have a consistent goal in life, you can not live it in a consistent way. - Marcus Aurelius --}}
</div>