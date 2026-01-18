<?php

use App\Livewire\OrgChartEditor;
use Livewire\Livewire;

test('the application loads the org chart component', function () {
    Livewire::test(OrgChartEditor::class)
        ->assertSuccessful()
        ->assertSee('Organisation Chart');
});
