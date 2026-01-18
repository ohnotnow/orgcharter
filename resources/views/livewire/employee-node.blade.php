<div
    wire:key="employee-{{ $employee->id }}"
    class="rounded-lg border border-zinc-200 dark:border-zinc-700 bg-white dark:bg-zinc-800"
    style="margin-left: {{ $depth * 1.5 }}rem;"
>
    {{-- Employee card - this is the draggable item --}}
    <div
        wire:sort:item="{{ $employee->id }}"
        class="flex items-center gap-3 p-3"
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
        wire:sort="sortEmployee renderList async"
        wire:sort:group="employees"
        class="pb-2 space-y-2 min-h-[40px] mx-2 mb-2 border-2 border-dashed border-transparent rounded-lg transition-colors hover:border-zinc-300 dark:hover:border-zinc-600"
    >
        @forelse($this->directReports as $report)
            <livewire:employee-node
                :employee="$report"
                :depth="$depth + 1"
                :key="'node-'.$report->id"
            />
        @empty
            <flux:text size="xs" class="text-center py-2 text-zinc-400">
                Drop here to add direct report
            </flux:text>
        @endforelse
    </div>
</div>
