<?php

use App\Livewire\EmployeeNode;
use App\Models\Employee;
use Livewire\Livewire;

test('employee node renders with employee data', function () {
    $employee = Employee::factory()->create(['name' => 'Test Person', 'title' => 'Manager']);

    Livewire::test(EmployeeNode::class, ['employee' => $employee])
        ->assertSee('Test Person')
        ->assertSee('Manager');
});

test('employee node displays direct reports', function () {
    $manager = Employee::factory()->create(['name' => 'The Manager']);
    $report = Employee::factory()->create([
        'name' => 'Direct Report',
        'reports_to_id' => $manager->id,
    ]);

    Livewire::test(EmployeeNode::class, ['employee' => $manager])
        ->assertSee('The Manager')
        ->assertSee('Direct Report');
});

test('sortEmployee reorders within same manager', function () {
    $manager = Employee::factory()->create();
    $first = Employee::factory()->create(['reports_to_id' => $manager->id, 'sort_order' => 0]);
    $second = Employee::factory()->create(['reports_to_id' => $manager->id, 'sort_order' => 1]);

    Livewire::test(EmployeeNode::class, ['employee' => $manager])
        ->call('sortEmployee', $second->id, 0);

    expect($second->fresh()->sort_order)->toBe(0);
    expect($first->fresh()->sort_order)->toBe(1);
});

test('sortEmployee moves employee from different manager', function () {
    $manager1 = Employee::factory()->create();
    $manager2 = Employee::factory()->create();
    $employee = Employee::factory()->create(['reports_to_id' => $manager1->id]);

    Livewire::test(EmployeeNode::class, ['employee' => $manager2])
        ->call('sortEmployee', $employee->id, 0);

    expect($employee->fresh()->reports_to_id)->toBe($manager2->id);
});

test('sortEmployee prevents moving to descendant', function () {
    $manager = Employee::factory()->create(['reports_to_id' => null]);
    $child = Employee::factory()->create(['reports_to_id' => $manager->id]);

    // Try to move manager under their own child - should be prevented
    Livewire::test(EmployeeNode::class, ['employee' => $child])
        ->call('sortEmployee', $manager->id, 0);

    // Manager should still be a root, not under child
    expect($manager->fresh()->reports_to_id)->toBeNull();
});

test('sortEmployee prevents moving to self', function () {
    $employee = Employee::factory()->create(['reports_to_id' => null]);

    Livewire::test(EmployeeNode::class, ['employee' => $employee])
        ->call('sortEmployee', $employee->id, 0);

    // Employee should still be a root
    expect($employee->fresh()->reports_to_id)->toBeNull();
});

test('dispatches open-edit-modal event', function () {
    $employee = Employee::factory()->create();

    Livewire::test(EmployeeNode::class, ['employee' => $employee])
        ->call('openEditModal')
        ->assertDispatched('open-edit-modal', employeeId: $employee->id);
});

test('dispatches open-add-modal event', function () {
    $employee = Employee::factory()->create();

    Livewire::test(EmployeeNode::class, ['employee' => $employee])
        ->call('openAddModal')
        ->assertDispatched('open-add-modal', managerId: $employee->id);
});

test('dispatches open-delete-modal event', function () {
    $employee = Employee::factory()->create();

    Livewire::test(EmployeeNode::class, ['employee' => $employee])
        ->call('openDeleteModal')
        ->assertDispatched('open-delete-modal', employeeId: $employee->id);
});

test('dispatches employee-moved event after sorting', function () {
    $manager = Employee::factory()->create();
    $employee = Employee::factory()->create(['reports_to_id' => null]);

    Livewire::test(EmployeeNode::class, ['employee' => $manager])
        ->call('sortEmployee', $employee->id, 0)
        ->assertDispatched('employee-moved');
});
