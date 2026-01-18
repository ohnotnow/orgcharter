<div
    wire:key="employee-{{ $employee->id }}"
    wire:sort:item="{{ $employee->id }}"
    class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800"
    style="margin-left: {{ $depth * 1.5 }}rem;"
>
    <div class="flex items-center gap-3 p-3">
        {{-- Drag Handle --}}
        <div wire:sort:handle class="cursor-grab text-zinc-400 hover:text-zinc-600 dark:hover:text-zinc-300">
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
        <div wire:sort:ignore class="flex items-center gap-1">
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

    {{-- Direct Reports (nested sortable group) --}}
    @if($employee->directReports->isNotEmpty())
        <div
            class="pb-2 space-y-2"
            wire:sort="sortEmployee({{ $employee->id }})"
            wire:sort:group="employees"
        >
            @foreach($employee->directReports as $report)
                @include('livewire.partials.employee-node', ['employee' => $report, 'depth' => $depth + 1])
            @endforeach
        </div>
    @endif
</div>
