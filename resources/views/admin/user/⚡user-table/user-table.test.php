<?php

use Livewire\Livewire;

it('renders successfully', function () {
    Livewire::test('admin::user.user-table')
        ->assertStatus(200);
});
