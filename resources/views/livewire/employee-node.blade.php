{{-- Tailwind safelist: pl-0 pl-4 pl-8 pl-12 pl-16 pl-20 pl-24 --}}
<div
    wire:key="employee-{{ $employee->id }}"
    class="{{ $this->paddingClass }}"
>
    {{-- Employee card - this is the draggable item --}}
    <div
        wire:sort:item="{{ $employee->id }}"
        class="flex items-center gap-3 p-3 rounded-lg border-2 border-zinc-300 dark:border-zinc-600 bg-zinc-50 dark:bg-zinc-700 shadow-sm"
    >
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
                <flux:text size="sm" class="truncate">
                    {{ $employee->title }}
                </flux:text>
            @endif
        </div>

        {{-- Actions - ignored for drag --}}
        <div wire:sort:ignore class="flex items-center gap-1">
            <flux:button wire:click="openEditModal" variant="ghost" size="xs" class="cursor-pointer">
                Edit
            </flux:button>
            <flux:button wire:click="openAddModal" variant="ghost" size="xs" class="cursor-pointer">
                +
            </flux:button>
            <flux:button wire:click="openDeleteModal" variant="ghost" size="xs" class="cursor-pointer text-red-600 hover:text-red-700">
                &times;
            </flux:button>
        </div>
    </div>

    {{-- Drop zone for direct reports --}}
    <div
        wire:sort="sortEmployee"
        wire:sort:group="employees"
        class="flex flex-col gap-2 pt-2 empty:pt-0"
    >
        @forelse($this->directReports as $report)
            <livewire:employee-node
                :employee="$report"
                :depth="$depth + 1"
                :key="'node-'.$report->id"
            />
        @empty
            {{-- Empty state hidden unless dragging - could add visual hint later --}}
        @endforelse
    </div>
</div>
