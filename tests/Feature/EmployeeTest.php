<?php

use App\Models\Employee;

test('employee can have a manager', function () {
    $manager = Employee::factory()->create();
    $report = Employee::factory()->create(['reports_to_id' => $manager->id]);

    expect($report->reportsTo->id)->toBe($manager->id);
    expect($manager->directReports)->toHaveCount(1);
    expect($manager->directReports->first()->id)->toBe($report->id);
});

test('employee direct reports are ordered by sort_order', function () {
    $manager = Employee::factory()->create();
    $third = Employee::factory()->create(['reports_to_id' => $manager->id, 'sort_order' => 2]);
    $first = Employee::factory()->create(['reports_to_id' => $manager->id, 'sort_order' => 0]);
    $second = Employee::factory()->create(['reports_to_id' => $manager->id, 'sort_order' => 1]);

    $manager->refresh();

    expect($manager->directReports->pluck('id')->toArray())
        ->toBe([$first->id, $second->id, $third->id]);
});

test('getTree returns full hierarchy', function () {
    $root = Employee::factory()->create(['reports_to_id' => null]);
    $child = Employee::factory()->create(['reports_to_id' => $root->id]);
    $grandchild = Employee::factory()->create(['reports_to_id' => $child->id]);

    $tree = Employee::getTree();

    expect($tree)->toHaveCount(1);
    expect($tree->first()->id)->toBe($root->id);
    expect($tree->first()->directReports)->toHaveCount(1);
    expect($tree->first()->directReports->first()->directReports)->toHaveCount(1);
});

test('employee can be moved to different manager', function () {
    $manager1 = Employee::factory()->create();
    $manager2 = Employee::factory()->create();
    $employee = Employee::factory()->create(['reports_to_id' => $manager1->id]);

    $employee->moveTo($manager2);

    expect($employee->fresh()->reports_to_id)->toBe($manager2->id);
    expect($manager1->fresh()->directReports)->toHaveCount(0);
    expect($manager2->fresh()->directReports)->toHaveCount(1);
});

test('employee cannot be moved to own descendant', function () {
    $manager = Employee::factory()->create();
    $child = Employee::factory()->create(['reports_to_id' => $manager->id]);
    $grandchild = Employee::factory()->create(['reports_to_id' => $child->id]);

    $manager->moveTo($grandchild);

    expect($manager->fresh()->reports_to_id)->toBeNull();
});

test('isAncestorOf correctly identifies ancestors', function () {
    $grandparent = Employee::factory()->create();
    $parent = Employee::factory()->create(['reports_to_id' => $grandparent->id]);
    $child = Employee::factory()->create(['reports_to_id' => $parent->id]);
    $unrelated = Employee::factory()->create();

    expect($grandparent->isAncestorOf($child))->toBeTrue();
    expect($grandparent->isAncestorOf($parent))->toBeTrue();
    expect($parent->isAncestorOf($child))->toBeTrue();
    expect($child->isAncestorOf($grandparent))->toBeFalse();
    expect($unrelated->isAncestorOf($child))->toBeFalse();
});

test('reorderSiblings updates sort_order correctly', function () {
    $manager = Employee::factory()->create();
    $first = Employee::factory()->create(['reports_to_id' => $manager->id, 'sort_order' => 0]);
    $second = Employee::factory()->create(['reports_to_id' => $manager->id, 'sort_order' => 1]);
    $third = Employee::factory()->create(['reports_to_id' => $manager->id, 'sort_order' => 2]);

    Employee::reorderSiblings([$third->id, $first->id, $second->id]);

    expect($third->fresh()->sort_order)->toBe(0);
    expect($first->fresh()->sort_order)->toBe(1);
    expect($second->fresh()->sort_order)->toBe(2);
});

test('toTreeArray returns correct structure', function () {
    $manager = Employee::factory()->create([
        'username' => 'manager1',
        'email' => 'manager@test.com',
        'name' => 'Manager Person',
        'title' => 'Manager Title',
    ]);
    $report = Employee::factory()->create([
        'username' => 'report1',
        'email' => 'report@test.com',
        'name' => 'Report Person',
        'title' => 'Report Title',
        'reports_to_id' => $manager->id,
    ]);

    $manager->load('directReports');
    $array = $manager->toTreeArray();

    expect($array)->toHaveKeys(['id', 'username', 'email', 'name', 'title', 'children']);
    expect($array['username'])->toBe('manager1');
    expect($array['children'])->toHaveCount(1);
    expect($array['children'][0]['username'])->toBe('report1');
});
