<div class="p-6">
    <div class="flex items-center justify-between mb-6">
        <flux:heading size="xl">Organisation Chart</flux:heading>
        <div class="flex gap-2">
            <flux:button wire:click="openAddModal(null)" variant="primary" size="sm">
                Add Root Employee
            </flux:button>
            <flux:button :href="route('api.org-chart')" target="_blank" variant="ghost" size="sm">
                Export JSON
            </flux:button>
        </div>
    </div>

    @if($this->rootEmployees->isEmpty())
        <flux:callout variant="warning">
            No employees found. Add a root employee to get started.
        </flux:callout>
    @else
        {{-- Root-level drop zone --}}
        <div
            wire:sort="sortEmployee"
            wire:sort:group="employees"
            wire:transition
            class="flex flex-col gap-3 min-h-[50px] border-2 border-dashed border-transparent hover:border-zinc-300 dark:hover:border-zinc-600 rounded-lg transition-colors p-2"
        >
            @foreach($this->rootEmployees as $employee)
                <livewire:employee-node
                    :employee="$employee"
                    :depth="0"
                    :key="'node-'.$employee->id"
                />
            @endforeach
        </div>
    @endif

    {{-- Edit Modal --}}
    <flux:modal wire:model="showEditModal" variant="flyout">
        <div class="space-y-6">
            <flux:heading size="lg">Edit Employee</flux:heading>

            <form wire:submit="updateEmployee" class="space-y-4">
                <flux:input wire:model="formName" label="Name" required />
                <flux:input wire:model="formTitle" label="Title" />
                <flux:input wire:model="formUsername" label="Username" required />
                <flux:input wire:model="formEmail" label="Email" type="email" required />

                <div class="flex justify-end gap-2 pt-4">
                    <flux:button wire:click="closeModals" variant="ghost">Cancel</flux:button>
                    <flux:button type="submit" variant="primary">Save Changes</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    {{-- Add Modal --}}
    <flux:modal wire:model="showAddModal" variant="flyout">
        <div class="space-y-6">
            <flux:heading size="lg">Add New Employee</flux:heading>

            <form wire:submit="addEmployee" class="space-y-4">
                <flux:input wire:model="formName" label="Name" required />
                <flux:input wire:model="formTitle" label="Title" />
                <flux:input wire:model="formUsername" label="Username" required />
                <flux:input wire:model="formEmail" label="Email" type="email" required />

                <div class="flex justify-end gap-2 pt-4">
                    <flux:button wire:click="closeModals" variant="ghost">Cancel</flux:button>
                    <flux:button type="submit" variant="primary">Add Employee</flux:button>
                </div>
            </form>
        </div>
    </flux:modal>

    {{-- Delete Confirmation Modal --}}
    <flux:modal wire:model="showDeleteModal" variant="flyout">
        <div class="space-y-6">
            <flux:heading size="lg">Delete Employee</flux:heading>

            <flux:text>
                Are you sure you want to delete this employee? Any direct reports will be reassigned to their manager's manager.
            </flux:text>

            <div class="flex justify-end gap-2">
                <flux:button wire:click="closeModals" variant="ghost">Cancel</flux:button>
                <flux:button wire:click="deleteEmployee" variant="danger">Delete</flux:button>
            </div>
        </div>
    </flux:modal>
</div>
