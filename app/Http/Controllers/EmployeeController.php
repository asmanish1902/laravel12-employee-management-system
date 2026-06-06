<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEmployeeRequest;
use App\Http\Requests\UpdateEmployeeRequest;
use App\Models\Employee;
use App\Services\EmployeeServices;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function __construct(private EmployeeServices $employeeService) {}

    public function index(Request $request)
    {
        $employees = $this->employeeService->getEmployees($request->search, $request->designation);

        $designations = $this->employeeService->getUniqueDesignations();

        return view('employees.index', compact('employees', 'designations'));
    }

    public function create()
    {
        return view('employees.create');
    }

    public function store(StoreEmployeeRequest $request)
    {

        $this->employeeService->createEmployee(
            $request->validated()
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee created successfully.');
    }

    public function edit(int $id)
    {
        $employee = $this->employeeService->getEmployee($id);

        $this->authorize('update', $employee);

        return view('employees.edit', compact('employee'));
    }

    public function update(UpdateEmployeeRequest $request, int $id)
    {

        $employee = $this->employeeService->getEmployee($id);

        $this->authorize('update', $employee);


        $this->employeeService->updateEmployee(
            $id,
            $request->validated()
        );

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(int $id)
    {

        $employee = $this->employeeService->getEmployee($id);

        $this->authorize('delete', $employee);

        $this->employeeService->deleteEmployee($id);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee move to trash successfully.');
    }

    public function trash()
    {
        $employees = $this->employeeService
            ->getTrashedEmployees();

        return view(
            'employees.trash',
            compact('employees')
        );
    }

    public function restore(int $id)
    {
        $employee = $this->employeeService->findWithTrashed($id);

        $this->authorize('restore', $employee);

        $this->employeeService->restoreEmployee($id);

        return redirect()->back()
            ->with(
                'success',
                'Employee restored successfully.'
            );
    }

    public function forceDestroy(int $id)
    {

        $employee = $this->employeeService->findWithTrashed($id);

        $this->authorize('forceDelete', $employee);

        $this->employeeService->deleteEmployeePermanent($id);

        // echo "<pre>";print_r($employee);die;

        return redirect()
            ->route('employees.index')
            ->with('success', 'Employee deleted successfully.');
    }
}
