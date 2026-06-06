<?php

namespace App\Services;

use App\Exceptions\EmployeeException;
use App\Models\Employee;
use Illuminate\Support\Facades\DB;
use App\Repositories\Interfaces\EmployeeRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class EmployeeServices
{
    public function __construct(private EmployeeRepositoryInterface $repository) {}

    public function getEmployees(?string $search = null, ?string $designation = null)
    {
        return $this->repository->getAll($search, $designation);
    }


    public function getUniqueDesignations()
    {
        return $this->repository->getDistinctDesignations();
    }

    public function getEmployee(int $id)
    {
        try {

            return $this->repository->find($id);
        } catch (\Throwable $e) {
            Log::error('Employee Not Found', [
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw EmployeeException::notFound();
        }
    }

    public function createEmployee(array $data): Employee
    {
        try {
            return DB::transaction(function () use ($data) {


                // image upload
                if (isset($data['image'])) {
                    $data['image'] = $data['image']->store(
                        'employees',
                        'public'
                    );
                }

                return $this->repository->create($data);
            });
        } catch (\Throwable $e) {
            Log::error('Employee Creation Failed', [
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw new EmployeeException(
                'Unable to create employee at this time.'
            );
        }
    }

    public function updateEmployee(int $id, array $data): bool
    {
        try {

            return DB::transaction(function () use ($id, $data) {

                $employee = $this->repository->find($id);

                if (isset($data['image'])) {

                    // delete old image
                    if ($employee->image && Storage::disk('public')->exists($employee->image)) {
                        Storage::disk('public')->delete($employee->image);
                    }

                    $data['image'] = $data['image']->store('employees', 'public');
                }

                return $this->repository
                    ->update($employee, $data);
            });
        } catch (\Throwable $e) {

            Log::error('Employee Update Failed', [
                'employee_id' => $id,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);

            throw new EmployeeException(
                'Unable to update employee.'
            );
        }
    }

    public function deleteEmployee(int $id): bool
    {

        try {
            return DB::transaction(function () use ($id) {
                $employee = $this->repository->find($id);

                // if ($employee->image && Storage::disk('public')->exists($employee->image)) {

                //     Storage::disk('public')->delete($employee->image);
                // }

                return $this->repository->delete($employee);
            });
        } catch (\Throwable $e) {

            Log::error('Employee Delete Failed', [
                'employee_id' => $id,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);

            throw new EmployeeException(
                'Unable to delete employee.'
            );
        }
    }


    public function getTrashedEmployees()
    {
        try {
            return $this->repository->getTrashed();
        } catch (\Throwable $e) {
            Log::error('Failed to fetch trashed employees', [
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);

            throw new EmployeeException(
                'Unable to fetch temporary deleted employee.'
            );
        }
    }


    public function findWithTrashed(int $id)
    {

        try {
            return $this->repository->getTrashById($id);
        } catch (\Throwable $e) {
            Log::error('Failed to find temp deleted employee', [
                'employee_id' => $id,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);

            throw new EmployeeException(
                'Unable to find temporary deleted employee.'
            );
        }
    }


    public function restoreEmployee(int $id): bool
    {
        try {
            return $this->repository->restore($id);
        } catch (\Throwable $e) {
            Log::error('Failed to restore temp deleted employee', [
                'employee_id' => $id,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);

            throw new EmployeeException(
                'Unable to restore temporary deleted employee.'
            );
        }
    }


    public function deleteEmployeePermanent(int $id): bool
    {

        try {
            return DB::transaction(function () use ($id) {
                $employee = $this->repository->getTrashById($id);

                if ($employee->image && Storage::disk('public')->exists($employee->image)) {

                    Storage::disk('public')->delete($employee->image);
                }

                return $this->repository->forceDelete($employee);
            });
        } catch (\Throwable $e) {

            Log::error('Employee Permanent Delete Failed', [
                'employee_id' => $id,
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);

            throw new EmployeeException(
                'Unable to delete employee permanently.'
            );
        }
    }





    // ================ Dashboard Services =======================
    public function getStats()
    {
        try {
            return $this->repository->getStats();
        } catch (\Throwable $e) {
            Log::error('Employee Details are not found!', [
                'user_id' => Auth::id(),
                'message' => $e->getMessage(),
            ]);

            throw new EmployeeException(
                'Unable to load dashboard statistics.'
            );
        }
    }
}
