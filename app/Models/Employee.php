<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Employee extends Model
{
    /** @use HasFactory<\Database\Factories\EmployeeFactory> */
    use HasFactory;

    protected $fillable = [
        'username',
        'email',
        'name',
        'title',
        'reports_to_id',
        'sort_order',
    ];

    // Relationships

    public function reportsTo(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'reports_to_id');
    }

    public function directReports(): HasMany
    {
        return $this->hasMany(Employee::class, 'reports_to_id')->orderBy('sort_order');
    }

    // Scopes

    public function scopeRoots($query)
    {
        return $query->whereNull('reports_to_id');
    }

    // Custom methods

    /**
     * Get the full tree starting from root employees.
     *
     * @return Collection<int, Employee>
     */
    public static function getTree(): Collection
    {
        return static::roots()
            ->with('directReports')
            ->orderBy('sort_order')
            ->get()
            ->each(fn ($employee) => $employee->loadDescendants());
    }

    /**
     * Recursively load all descendants.
     */
    public function loadDescendants(): void
    {
        $this->directReports->each(function ($report) {
            $report->load('directReports');
            $report->loadDescendants();
        });
    }

    /**
     * Move this employee to report to a new manager.
     */
    public function moveTo(?Employee $newManager): void
    {
        $newManagerId = $newManager?->id;

        if ($newManagerId === $this->id) {
            return;
        }

        if ($newManager && $this->isAncestorOf($newManager)) {
            return;
        }

        $this->reports_to_id = $newManagerId;
        $this->sort_order = static::where('reports_to_id', $newManagerId)->max('sort_order') + 1;
        $this->save();
    }

    /**
     * Get the depth of this employee in the tree (0 = root).
     */
    public function getDepth(): int
    {
        $depth = 0;
        $current = $this->reportsTo;

        while ($current) {
            $depth++;
            $current = $current->reportsTo;
        }

        return $depth;
    }

    /**
     * Check if this employee is an ancestor of another employee.
     */
    public function isAncestorOf(Employee $employee): bool
    {
        $current = $employee->reportsTo;

        while ($current) {
            if ($current->id === $this->id) {
                return true;
            }
            $current = $current->reportsTo;
        }

        return false;
    }

    /**
     * Reorder siblings based on new positions.
     *
     * @param  array<int, int>  $orderedIds  Array of employee IDs in desired order
     */
    public static function reorderSiblings(array $orderedIds): void
    {
        foreach ($orderedIds as $index => $id) {
            static::where('id', $id)->update(['sort_order' => $index]);
        }
    }

    /**
     * Convert the employee and descendants to a nested array for API.
     *
     * @return array<string, mixed>
     */
    public function toTreeArray(): array
    {
        return [
            'id' => $this->id,
            'username' => $this->username,
            'email' => $this->email,
            'name' => $this->name,
            'title' => $this->title,
            'children' => $this->directReports->map(fn ($child) => $child->toTreeArray())->all(),
        ];
    }
}
