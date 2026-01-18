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

    #[Computed]
    public function paddingClass(): string
    {
        // Tailwind safelist in template: pl-0 pl-4 pl-8 pl-12 pl-16 pl-20 pl-24
        $classes = ['pl-0', 'pl-4', 'pl-8', 'pl-12', 'pl-16', 'pl-20', 'pl-24'];
        $depth = $this->employee->getDepth();

        return $classes[min($depth, 6)];
    }

    /**
     * Handle sort event when an employee is dropped into this container.
     * Because this component owns the container, $this->employee is the destination manager.
     */
    public function sortEmployee($employeeId, $position): void
    {
        info('EmployeeNode::sortEmployee called', [
            'employeeId' => $employeeId,
            'position' => $position,
            'destinationManagerId' => $this->employee->id,
            'destinationManagerName' => $this->employee->name,
        ]);

        $employee = Employee::findOrFail($employeeId);

        info('Found employee to move', [
            'name' => $employee->name,
            'currentManagerId' => $employee->reports_to_id,
        ]);

        $destinationManagerId = $this->employee->id;

        // Prevent moving to self
        if ($employee->id === $destinationManagerId) {
            info('BLOCKED: Cannot move to self');

            return;
        }

        // Prevent cycle (can't move to own descendant)
        if ($employee->isAncestorOf($this->employee)) {
            info('BLOCKED: Cannot move to own descendant');

            return;
        }

        // Update manager if different
        if ($employee->reports_to_id !== $destinationManagerId) {
            info('Updating manager', [
                'from' => $employee->reports_to_id,
                'to' => $destinationManagerId,
            ]);
            $employee->reports_to_id = $destinationManagerId;
            $employee->save();
            info('Manager updated and saved');
        } else {
            info('Same manager, just reordering');
        }

        // Reorder siblings at destination
        $siblings = Employee::where('reports_to_id', $destinationManagerId)
            ->where('id', '!=', $employee->id)
            ->orderBy('sort_order')
            ->pluck('id')
            ->toArray();

        array_splice($siblings, $position, 0, [$employee->id]);

        info('Reordering siblings', [
            'newOrder' => $siblings,
        ]);

        Employee::reorderSiblings($siblings);

        info('Reorder complete, dispatching employee-moved');

        // Clear computed cache and notify other components
        unset($this->directReports);
        $this->dispatch('employee-moved');
    }

    #[On('employee-moved')]
    #[On('employee-updated')]
    public function refresh(): void
    {
        unset($this->directReports);
        unset($this->paddingClass);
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
