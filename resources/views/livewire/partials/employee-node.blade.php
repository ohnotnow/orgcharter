<div
    wire:key="employee-{{ $employee->id }}"
    class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800"
    style="margin-left: {{ $depth * 1.5 }}rem;"
    x-data="{ dragging: false }"
    draggable="true"
    x-on:dragstart.stop="dragging = true; $event.dataTransfer.setData('employeeId', '{{ $employee->id }}'); $event.dataTransfer.effectAllowed = 'move'"
    x-on:dragend="dragging = false"
    x-bind:class="{ 'opacity-50': dragging }"
>
    <div class="flex items-center gap-3 p-3">
        {{-- Drag Handle --}}
        <div class="cursor-grab text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                <path d="M7 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 2zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 7 14zm6-8a2 2 0 1 0-.001-4.001A2 2 0 0 0 13 6zm0 2a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 8zm0 6a2 2 0 1 0 .001 4.001A2 2 0 0 0 13 14z"/>
            </svg>
        </div>

        {{-- Employee Info --}}
        <div class="flex-1 min-w-0">
            <div class="font-medium text-zinc-900 dark:text-zinc-100 truncate">
                {{ $employee->name }}
            </div>
            @if($employee->title)
                <div class="text-sm text-zinc-500 dark:text-zinc-400 truncate">
                    {{ $employee->title }}
                </div>
            @endif
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-1">
            <flux:button wire:click="openEditModal({{ $employee->id }})" variant="ghost" size="xs" class="cursor-pointer">
                Edit
            </flux:button>
            <flux:button wire:click="openAddModal({{ $employee->id }})" variant="ghost" size="xs" class="cursor-pointer">
                +
            </flux:button>
            <flux:button wire:click="openDeleteModal({{ $employee->id }})" variant="ghost" size="xs" class="cursor-pointer text-red-600 hover:text-red-700">
                &times;
            </flux:button>
        </div>
    </div>

    {{-- Drop zone for direct reports --}}
    <div
        class="pb-2 space-y-2 min-h-[40px] mx-2 mb-2 border-2 border-dashed border-transparent rounded-lg transition-colors"
        x-data="{ dragover: false }"
        x-on:dragover.prevent.stop="dragover = true"
        x-on:dragleave.stop="dragover = false"
        x-on:drop.prevent.stop="dragover = false; $wire.moveEmployee($event.dataTransfer.getData('employeeId'), {{ $employee->id }})"
        x-bind:class="{ 'border-blue-400 bg-blue-50 dark:bg-blue-900/20': dragover }"
    >
        @if($employee->directReports->isNotEmpty())
            @foreach($employee->directReports as $report)
                @include('livewire.partials.employee-node', ['employee' => $report, 'depth' => $depth + 1])
            @endforeach
        @else
            <div class="text-xs text-zinc-400 dark:text-zinc-500 text-center py-2" x-show="dragover">
                Drop here to assign as direct report
            </div>
        @endif
    </div>
</div>
