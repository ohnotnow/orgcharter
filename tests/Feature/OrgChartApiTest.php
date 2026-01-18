<?php

use App\Models\Employee;

test('api returns empty array when no employees exist', function () {
    $response = $this->getJson('/api/org-chart');

    $response->assertSuccessful()
        ->assertJson([]);
});

test('api returns nested tree structure', function () {
    $root = Employee::factory()->create([
        'username' => 'root1',
        'email' => 'root@test.com',
        'name' => 'Root Person',
        'title' => 'CEO',
    ]);
    $child = Employee::factory()->create([
        'username' => 'child1',
        'email' => 'child@test.com',
        'name' => 'Child Person',
        'title' => 'Manager',
        'reports_to_id' => $root->id,
    ]);

    $response = $this->getJson('/api/org-chart');

    $response->assertSuccessful()
        ->assertJson([
            [
                'id' => $root->id,
                'username' => 'root1',
                'email' => 'root@test.com',
                'name' => 'Root Person',
                'title' => 'CEO',
                'children' => [
                    [
                        'id' => $child->id,
                        'username' => 'child1',
                        'email' => 'child@test.com',
                        'name' => 'Child Person',
                        'title' => 'Manager',
                        'children' => [],
                    ],
                ],
            ],
        ]);
});

test('api returns multiple root employees', function () {
    $root1 = Employee::factory()->create(['sort_order' => 0]);
    $root2 = Employee::factory()->create(['sort_order' => 1]);

    $response = $this->getJson('/api/org-chart');

    $response->assertSuccessful()
        ->assertJsonCount(2);

    $data = $response->json();
    expect($data[0]['id'])->toBe($root1->id);
    expect($data[1]['id'])->toBe($root2->id);
});
