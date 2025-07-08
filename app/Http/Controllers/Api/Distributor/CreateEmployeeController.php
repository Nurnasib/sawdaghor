<?php

namespace App\Http\Controllers\Api\Distributor;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Hash;
use Illuminate\Http\Request;

class CreateEmployeeController extends Controller
{
    public function employeeindex($id)
    {
        // Fetch employees based on the distributor_id
        $employees = Employee::where('distributor_id', $id)->get();

        $info = [];
        foreach ($employees as $employee) {
            $info[] = [
                "id" => $employee->id, // Assuming permission is a comma-separated string
                "first_name" => $employee->first_name,
                "last_name" => $employee->last_name,
                "email" => $employee->email,
                "phone_number" => $employee->phone_number,
                "position" => $employee->position,
                "salary" => $employee->salary,
                "hire_date" => $employee->hire_date,
                "permissions" => $employee->permission, // Assuming permission is a comma-separated string
            ];
        }

        return response()->json($info);
    }

    public function index()
    {
        $permissions = [];
        try {
            $permissions[] = [
                'Dashboard' => 1,
                'Order Now' => 2,
                'All Orders' => 3,
                'Create Agent' => 4,
                'Agent Order' => 6,
                'In Processing' => 7,
                'Agent List' => 8,
                'Paid History' => 9,
                'Profile' => 11,
            ];

            return response()->json(
                $permissions
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while fetching permissions.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function store(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:employees,email',
                'phone_number' => 'required|string|max:15',
                'position' => 'required|string|max:255',
                'salary' => 'required|numeric',
                'hire_date' => 'required|date',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $employee = new Employee();
            $employee->first_name = $validatedData['first_name'];
            $employee->last_name = $validatedData['last_name'];
            $employee->email = $validatedData['email'];
            $employee->phone_number = $validatedData['phone_number'];
            $employee->position = $validatedData['position'];
            $employee->salary = $validatedData['salary'];
            $employee->hire_date = $validatedData['hire_date'];
            $employee->permission = implode(',', $request->permissions);
            $employee->password = Hash::make($validatedData['password']);
            $employee->distributor_id = $id;
            $employee->save();

            return response()->json([
                'success' => true,
                'message' => 'Employee created successfully',
                'data' => $employee,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during employee creation.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
    public function update(Request $request, $id)
    {
        try {
            $employee = Employee::findOrFail($id);

            $validatedData = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|email|unique:employees,email,' . $id,
                'phone' => 'required|string|max:15',
                'position' => 'required|string|max:255',
                'salary' => 'required|numeric',
                'hire_date' => 'required|date',
                'password' => 'nullable|string|min:8|confirmed',
            ]);

            $employee->first_name = $validatedData['first_name'];
            $employee->last_name = $validatedData['last_name'];
            $employee->email = $validatedData['email'];
            $employee->phone_number = $validatedData['phone'];
            $employee->position = $validatedData['position'];
            $employee->salary = $validatedData['salary'];
            $employee->hire_date = $validatedData['hire_date'];

            if ($request->filled('password')) {
                $employee->password = Hash::make($validatedData['password']);
            }

            if ($request->has('permissions')) {
                $employee->permission = implode(',', $request->permissions);
            }

            $employee->save();

            return response()->json([
                'success' => true,
                'message' => 'Employee updated successfully',
                'data' => $employee,
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'An error occurred during employee update.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
