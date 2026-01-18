<?php

namespace App\Livewire;

use App\Models\Employee;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('components.layouts.app')]
class OrgChartEditor extends Component
{
    public bool $showEditModal = false;

    public bool $showAddModal = false;

    public bool $showDeleteModal = false;

    public ?int $editingEmployeeId = null;

    public ?int $addingToManagerId = null;

    public ?int $deletingEmployeeId = null;

    public string $formName = '';

    public string $formTitle = '';

    public string $formUsername = '';

    public string $formEmail = '';

    #[Computed]
    public function employees(): Collection
    {
        return Employee::getTree();
    }

    public function sortEmployee($employeeId, $position, $groupId = null): void
    {
        $employee = Employee::findOrFail($employeeId);

        if ($groupId !== null) {
            $newManagerId = $groupId === 'root' ? null : (int) str_replace('manager-', '', $groupId);

            if ($newManagerId !== $employee->reports_to_id) {
                $newManager = $newManagerId ? Employee::find($newManagerId) : null;

                if ($newManager && $employee->isAncestorOf($newManager)) {
                    return;
                }

                $employee->reports_to_id = $newManagerId;
            }
        }

        $siblings = Employee::where('reports_to_id', $employee->reports_to_id)
            ->where('id', '!=', $employee->id)
            ->orderBy('sort_order')
            ->pluck('id')
            ->toArray();

        array_splice($siblings, $position, 0, [$employee->id]);

        Employee::reorderSiblings($siblings);

        $employee->save();
        unset($this->employees);
    }

    public function openEditModal(int $employeeId): void
    {
        $employee = Employee::findOrFail($employeeId);
        $this->editingEmployeeId = $employeeId;
        $this->formName = $employee->name;
        $this->formTitle = $employee->title ?? '';
        $this->formUsername = $employee->username;
        $this->formEmail = $employee->email;
        $this->showEditModal = true;
    }

    public function updateEmployee(): void
    {
        $this->validate([
            'formName' => 'required|string|max:255',
            'formTitle' => 'nullable|string|max:255',
            'formUsername' => 'required|string|max:255|unique:employees,username,'.$this->editingEmployeeId,
            'formEmail' => 'required|email|max:255|unique:employees,email,'.$this->editingEmployeeId,
        ]);

        $employee = Employee::findOrFail($this->editingEmployeeId);
        $employee->update([
            'name' => $this->formName,
            'title' => $this->formTitle ?: null,
            'username' => $this->formUsername,
            'email' => $this->formEmail,
        ]);

        $this->closeModals();
        unset($this->employees);
    }

    public function openAddModal(?int $managerId): void
    {
        $this->addingToManagerId = $managerId;
        $this->formName = '';
        $this->formTitle = '';
        $this->formUsername = '';
        $this->formEmail = '';
        $this->showAddModal = true;
    }

    public function addEmployee(): void
    {
        $this->validate([
            'formName' => 'required|string|max:255',
            'formTitle' => 'nullable|string|max:255',
            'formUsername' => 'required|string|max:255|unique:employees,username',
            'formEmail' => 'required|email|max:255|unique:employees,email',
        ]);

        $maxSortOrder = Employee::where('reports_to_id', $this->addingToManagerId)->max('sort_order') ?? -1;

        Employee::create([
            'name' => $this->formName,
            'title' => $this->formTitle ?: null,
            'username' => $this->formUsername,
            'email' => $this->formEmail,
            'reports_to_id' => $this->addingToManagerId,
            'sort_order' => $maxSortOrder + 1,
        ]);

        $this->closeModals();
        unset($this->employees);
    }

    public function openDeleteModal(int $employeeId): void
    {
        $this->deletingEmployeeId = $employeeId;
        $this->showDeleteModal = true;
    }

    public function deleteEmployee(): void
    {
        $employee = Employee::findOrFail($this->deletingEmployeeId);

        Employee::where('reports_to_id', $employee->id)
            ->update(['reports_to_id' => $employee->reports_to_id]);

        $employee->delete();

        $this->closeModals();
        unset($this->employees);
    }

    public function closeModals(): void
    {
        $this->showEditModal = false;
        $this->showAddModal = false;
        $this->showDeleteModal = false;
        $this->editingEmployeeId = null;
        $this->addingToManagerId = null;
        $this->deletingEmployeeId = null;
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.org-chart-editor');
    }
}
