<?php

namespace App\Http\Controllers;

use App\Models\EmployeeModel;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    /**
     * Display a listing of employees.
     */
    public function index(): JsonResponse
    {
        $employees = EmployeeModel::orderBy('empid')->get();

        return $this->respond('Employees retrieved successfully.', 200, $employees);
    }

    /**
     * Store a newly created employee in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employeename' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:255', 'unique:EmployeeTbl,code'],
            'gender' => ['required', 'string', 'max:255'],
            'positionid' => ['nullable', 'integer', 'exists:PositionTbl,positionid'],
        ]);

        $employee = EmployeeModel::create($validated);

        return $this->respond('Employee created successfully.', 201, $employee);
    }

    /**
     * Display the specified employee.
     */
    public function show(EmployeeModel $employee): JsonResponse
    {
        return $this->respond('Employee retrieved successfully.', 200, $employee);
    }

    /**
     * Update the specified employee in storage.
     */
    public function update(Request $request, EmployeeModel $employee): JsonResponse
    {
        $validated = $request->validate([
            'employeename' => ['sometimes', 'required', 'string', 'max:255'],
            'code' => ['sometimes', 'required', 'string', 'max:255', 'unique:EmployeeTbl,code,' . $employee->empid . ',empid'],
            'gender' => ['sometimes', 'required', 'string', 'max:255'],
            'positionid' => ['nullable', 'integer', 'exists:PositionTbl,positionid'],
        ]);

        $employee->update($validated);

        return $this->respond('Employee updated successfully.', 200, $employee->fresh());
    }

    /**
     * Remove the specified employee from storage.
     */
    public function destroy(EmployeeModel $employee): JsonResponse
    {
        try {
            $employee->delete();
        } catch (QueryException $e) {
            return $this->respond('Cannot delete employee because related salary or deduction records exist.', 409);
        }

        return $this->respond('Employee deleted successfully.', 200);
    }

    /**
     * Build a consistent JSON response with status code and message.
     */
    private function respond(string $message, int $status = 200, mixed $data = null): JsonResponse
    {
        $payload = [
            'status' => $status,
            'message' => $message,
        ];

        if ($data !== null) {
            $payload['data'] = $data;
        }

        return response()->json($payload, $status);
    }
}
