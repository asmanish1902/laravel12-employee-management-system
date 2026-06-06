<?php

namespace App\Repositories\Interfaces;

use App\Models\Employee;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface EmployeeRepositoryInterface
{
    public function getAll(): LengthAwarePaginator;

    public function getDistinctDesignations();

    public function find(int $id): Employee;

    public function create(array $data): Employee;

    public function update(Employee $employee, array $data): bool;

    public function delete(Employee $employee): bool;

    public function getTrashed();

    public function getTrashById(int $id): Employee;


    public function restore(int $id): bool;

    public function forceDelete(Employee $employee): bool;

    public function getStats(): array;
}
