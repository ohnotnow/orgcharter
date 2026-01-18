<?php

use App\Livewire\OrgChartEditor;
use App\Models\Employee;
use Livewire\Livewire;

test('component renders successfully', function () {
    Livewire::test(OrgChartEditor::class)
        ->assertSuccessful();
});

test('component displays employees', function () {
    $employee = Employee::factory()->create(['name' => 'John Smith']);

    Livewire::test(OrgChartEditor::class)
        ->assertSee('John Smith');
});

test('can open add modal', function () {
    Livewire::test(OrgChartEditor::class)
        ->call('openAddModal', null)
        ->assertSet('showAddModal', true)
        ->assertSet('addingToManagerId', null);
});

test('can add new root employee', function () {
    Livewire::test(OrgChartEditor::class)
        ->call('openAddModal', null)
        ->set('formName', 'New Person')
        ->set('formTitle', 'Director')
        ->set('formUsername', 'newuser1')
        ->set('formEmail', 'new@test.com')
        ->call('addEmployee')
        ->assertSet('showAddModal', false);

    expect(Employee::where('username', 'newuser1')->exists())->toBeTrue();
    expect(Employee::where('username', 'newuser1')->first()->reports_to_id)->toBeNull();
});

test('can add employee under manager', function () {
    $manager = Employee::factory()->create();

    Livewire::test(OrgChartEditor::class)
        ->call('openAddModal', $manager->id)
        ->set('formName', 'New Report')
        ->set('formTitle', 'Staff')
        ->set('formUsername', 'report1')
        ->set('formEmail', 'report@test.com')
        ->call('addEmployee');

    $newEmployee = Employee::where('username', 'report1')->first();
    expect($newEmployee->reports_to_id)->toBe($manager->id);
});

test('adding employee validates required fields', function () {
    Livewire::test(OrgChartEditor::class)
        ->call('openAddModal', null)
        ->set('formName', '')
        ->set('formUsername', '')
        ->set('formEmail', '')
        ->call('addEmployee')
        ->assertHasErrors(['formName', 'formUsername', 'formEmail']);

    expect(Employee::count())->toBe(0);
});

test('can open edit modal with employee data', function () {
    $employee = Employee::factory()->create([
        'name' => 'Original Name',
        'title' => 'Original Title',
        'username' => 'origuser',
        'email' => 'orig@test.com',
    ]);

    Livewire::test(OrgChartEditor::class)
        ->call('openEditModal', $employee->id)
        ->assertSet('showEditModal', true)
        ->assertSet('formName', 'Original Name')
        ->assertSet('formTitle', 'Original Title')
        ->assertSet('formUsername', 'origuser')
        ->assertSet('formEmail', 'orig@test.com');
});

test('can update employee', function () {
    $employee = Employee::factory()->create([
        'name' => 'Original Name',
        'username' => 'origuser',
        'email' => 'orig@test.com',
    ]);

    Livewire::test(OrgChartEditor::class)
        ->call('openEditModal', $employee->id)
        ->set('formName', 'Updated Name')
        ->set('formTitle', 'New Title')
        ->set('formUsername', 'updateduser')
        ->set('formEmail', 'updated@test.com')
        ->call('updateEmployee')
        ->assertSet('showEditModal', false);

    $employee->refresh();
    expect($employee->name)->toBe('Updated Name');
    expect($employee->title)->toBe('New Title');
    expect($employee->username)->toBe('updateduser');
    expect($employee->email)->toBe('updated@test.com');
});

test('can delete employee', function () {
    $employee = Employee::factory()->create();

    Livewire::test(OrgChartEditor::class)
        ->call('openDeleteModal', $employee->id)
        ->assertSet('showDeleteModal', true)
        ->call('deleteEmployee')
        ->assertSet('showDeleteModal', false);

    expect(Employee::find($employee->id))->toBeNull();
});

test('deleting employee reassigns direct reports to grandparent', function () {
    $grandparent = Employee::factory()->create();
    $parent = Employee::factory()->create(['reports_to_id' => $grandparent->id]);
    $child = Employee::factory()->create(['reports_to_id' => $parent->id]);

    Livewire::test(OrgChartEditor::class)
        ->call('openDeleteModal', $parent->id)
        ->call('deleteEmployee');

    $child->refresh();
    expect($child->reports_to_id)->toBe($grandparent->id);
});

test('deleting root employee makes direct reports into roots', function () {
    $root = Employee::factory()->create(['reports_to_id' => null]);
    $child = Employee::factory()->create(['reports_to_id' => $root->id]);

    Livewire::test(OrgChartEditor::class)
        ->call('openDeleteModal', $root->id)
        ->call('deleteEmployee');

    $child->refresh();
    expect($child->reports_to_id)->toBeNull();
});

test('can close modals', function () {
    Livewire::test(OrgChartEditor::class)
        ->call('openAddModal', null)
        ->assertSet('showAddModal', true)
        ->call('closeModals')
        ->assertSet('showAddModal', false)
        ->assertSet('showEditModal', false)
        ->assertSet('showDeleteModal', false);
});
