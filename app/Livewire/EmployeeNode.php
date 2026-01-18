<?php

namespace App\Livewire;

use App\Models\Employee;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

class EmployeeNode extends Component
{
    public Employee $employee;

    public int $depth = 0;

    #[Computed]
    public function directReports(): Collection
    {
        return $this->employee->directReports()->orderBy('sort_order')->get();
    }

    /**
     * Handle sort event when an employee is dropped into this container.
     * Because this component owns the container, $this->employee is the destination manager.
     */
    public function sortEmployee($employeeId, $position): void
    {
        $employee = Employee::findOrFail($employeeId);
        $destinationManagerId = $this->employee->id;

        // Prevent moving to self
        if ($employee->id === $destinationManagerId) {
            return;
        }

        // Prevent cycle (can't move to own descendant)
        if ($employee->isAncestorOf($this->employee)) {
            return;
        }

        // Update manager if different
        if ($employee->reports_to_id !== $destinationManagerId) {
            $employee->reports_to_id = $destinationManagerId;
            $employee->save();
        }

        // Reorder siblings at destination
        $siblings = Employee::where('reports_to_id', $destinationManagerId)
            ->where('id', '!=', $employee->id)
            ->orderBy('sort_order')
            ->pluck('id')
            ->toArray();

        array_splice($siblings, $position, 0, [$employee->id]);
        Employee::reorderSiblings($siblings);

        // Clear computed cache and notify other components
        unset($this->directReports);
        $this->dispatch('employee-moved');
    }

    #[On('employee-moved')]
    #[On('employee-updated')]
    public function refreshDirectReports(): void
    {
        unset($this->directReports);
        $this->employee->refresh();
    }

    public function openEditModal(): void
    {
        $this->dispatch('open-edit-modal', employeeId: $this->employee->id);
    }

    public function openAddModal(): void
    {
        $this->dispatch('open-add-modal', managerId: $this->employee->id);
    }

    public function openDeleteModal(): void
    {
        $this->dispatch('open-delete-modal', employeeId: $this->employee->id);
    }

    public function render()
    {
        return view('livewire.employee-node');
    }
}
