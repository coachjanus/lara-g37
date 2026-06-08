<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('admin::post.post-table')
        ->assertStatus(200);
});
