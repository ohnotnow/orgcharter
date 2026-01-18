<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Database\Seeder;

class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        // [$adminUser, $standardUser] = $this->createUsers();
        $this->createOrgChart();
    }

    private function createOrgChart(): void
    {
        $vc = Employee::factory()->create([
            'username' => '1000001a',
            'email' => 'vc@example.ac.uk',
            'name' => 'Sarah Thompson',
            'title' => 'Vice-Chancellor',
            'sort_order' => 0,
        ]);

        $deputyVC = Employee::factory()->create([
            'username' => '1000002b',
            'email' => 'deputy.vc@example.ac.uk',
            'name' => 'Michael Chen',
            'title' => 'Deputy Vice-Chancellor',
            'reports_to_id' => $vc->id,
            'sort_order' => 0,
        ]);

        $registrar = Employee::factory()->create([
            'username' => '1000003c',
            'email' => 'registrar@example.ac.uk',
            'name' => 'Emma Wilson',
            'title' => 'Registrar',
            'reports_to_id' => $vc->id,
            'sort_order' => 1,
        ]);

        $headIT = Employee::factory()->create([
            'username' => '1000004d',
            'email' => 'head.it@example.ac.uk',
            'name' => 'James Anderson',
            'title' => 'Head of IT Services',
            'reports_to_id' => $deputyVC->id,
            'sort_order' => 0,
        ]);

        $headHR = Employee::factory()->create([
            'username' => '1000005e',
            'email' => 'head.hr@example.ac.uk',
            'name' => 'Lisa Brown',
            'title' => 'Head of Human Resources',
            'reports_to_id' => $deputyVC->id,
            'sort_order' => 1,
        ]);

        $headFinance = Employee::factory()->create([
            'username' => '1000006f',
            'email' => 'head.finance@example.ac.uk',
            'name' => 'David Martinez',
            'title' => 'Head of Finance',
            'reports_to_id' => $registrar->id,
            'sort_order' => 0,
        ]);

        Employee::factory()->create([
            'username' => '1000007g',
            'email' => 'senior.dev@example.ac.uk',
            'name' => 'Rachel Green',
            'title' => 'Senior Developer',
            'reports_to_id' => $headIT->id,
            'sort_order' => 0,
        ]);

        Employee::factory()->create([
            'username' => '1000008h',
            'email' => 'sys.admin@example.ac.uk',
            'name' => 'Tom Harris',
            'title' => 'Systems Administrator',
            'reports_to_id' => $headIT->id,
            'sort_order' => 1,
        ]);
    }

    private function createUsers(): array
    {
        $adminUser = User::factory()->create([
            'username' => 'admin2x',
            'email' => 'admin2x@example.test',
            'password' => 'secret',
            'is_admin' => true,
            'forenames' => 'Jenny',
            'surname' => 'MacAdmin',
        ]);

        $standardUser = User::factory()->create([
            'username' => 'user2x',
            'email' => 'user2x@example.test',
            'password' => 'secret',
            'is_admin' => false,
            'forenames' => 'Olivia',
            'surname' => 'McUser',
        ]);

        return [$adminUser, $standardUser];
    }
}
