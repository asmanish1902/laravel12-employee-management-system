<?php

namespace App\Repositories;

use App\Models\Employee;
use Illuminate\Support\Facades\Auth;
use App\Repositories\Interfaces\EmployeeRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Override;

class EmployeeRepository implements EmployeeRepositoryInterface
{
    public function getAll(?string $search = null, ?string $designation = null): LengthAwarePaginator
    {
        return Employee::query()
            ->where('user_id', Auth::id())
            ->when($search, function ($q) use ($search) {
                $q->where(function ($innerQ) use ($search) {
                    $innerQ->where('name', 'ILIKE', "%{$search}%")
                        ->orWhere('email', 'ILIKE', "%{$search}%")
                        ->orWhere('phone', 'ILIKE', "%{$search}%")
                        ->orWhere('designation', 'ILIKE', "%{$search}%");
                });
            })
            ->when($designation, function ($q) use ($designation) {
                $q->where('designation', $designation);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();
    }


    public function getDistinctDesignations()
    {
        return Employee::query()
            ->whereNotNull('designation')
            ->where('designation', '!=', '')
            ->distinct()
            ->orderBy('designation', 'asc')
            ->pluck('designation');
    }

    public function find(int $id): Employee
    {
        return Employee::query()
            ->where('user_id', Auth::id())
            ->findOrFail($id);
    }

    public function create(array $data): Employee
    {
        $data['user_id'] = Auth::id();

        return Employee::create($data);
    }

    public function update(Employee $employee, array $data): bool
    {
        return $employee->update($data);
    }

    public function delete(Employee $employee): bool
    {
        return $employee->delete();
    }

    #[Override]
    public function getTrashed()
    {
        return Employee::onlyTrashed()
            ->where('user_id', Auth::id())
            ->paginate(10);
    }


    #[Override]
    public function getTrashById(int $id): Employee
    {
        return Employee::query()
            ->onlyTrashed()
            ->where('user_id', Auth::id())
            ->findOrFail($id);
    }

    #[Override]
    public function restore(int $id): bool
    {
        return Employee::onlyTrashed()
            ->where('user_id',  Auth::id())
            ->findOrFail($id)
            ->restore();
    }


    #[Override]
    public function forceDelete(Employee $employee): bool
    {
        return $employee->forceDelete();
    }



    //======================= Dashboard Repository ==================================

    public function getStats(): array
    {
        $userId = Auth::id();

        // Base query for active employees belonging to this user
        $activeQuery = Employee::where('user_id', $userId);

        return [
            // 1. Total Active Employees Count
            'employees' => (clone $activeQuery)->count(),

            // 2. Total Active Salary Sum
            'salary' => (clone $activeQuery)->sum('salary') ?? 0,

            // 3. Average Salary of Active Employees
            'average_salary' => (clone $activeQuery)->avg('salary') ?? 0,

            // 4. Total Trashed (Soft-Deleted) Employees Count
            'deleted_employees' => Employee::onlyTrashed()
                ->where('user_id', $userId)
                ->count(),
        ];
    }
}
