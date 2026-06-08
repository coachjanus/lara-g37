<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('admin::post.create')
        ->assertStatus(200);
});
