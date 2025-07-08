<?php
namespace App\Http\Controllers\Distributor;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use Auth;
use Hash;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::where('distributor_id', auth()->user()->id)->get();

        return view('backend.employee.index', compact('employees'));
    }

    public function login(Request $request)
    {

        // Validate the incoming login data
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::guard('employee')->attempt([
            'email' => $request->email,
            'password' => $request->password,
        ], $request->remember)) {

            session(['employee' => Auth::guard('employee')->user()]);

            return redirect()->route('home');
        }

        return back()->withErrors(['email' => 'These credentials do not match our records.']);
    }


    public function create()
    {
        return view('backend.employee.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'required|string|max:15',
            'position' => 'required|string|max:255',
            'salary' => 'required|numeric',
            'hire_date' => 'required|date',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $employee = new Employee();
        $employee->first_name = $request->first_name;
        $employee->last_name = $request->last_name;
        $employee->email = $request->email;
        $employee->phone_number = $request->phone;
        $employee->position = $request->position;
        $employee->salary = $request->salary;
        $employee->hire_date = $request->hire_date;
        $employee->permission = implode(',',$request->permissions);
        $employee->password = Hash::make($request->password); // Hash the password    ;
        $employee->distributor_id = auth()->user()->id;
        $employee->save();

        flash('Employee created successfully')->success();
        return redirect()->back();
    }

    public function edit($id)
    {
        $employee = Employee::findOrFail($id);

        return view('backend.employee.edit', compact('employee'));
    }

    public function update(Request $request, $id)
    {
        // Validate request data
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $id,
            'phone' => 'required|string|max:15',
            'position' => 'required|string|max:255',
            'salary' => 'required|numeric',
            'hire_date' => 'required|date',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        // Find the employee to update
        $employee = Employee::findOrFail($id);
        $employee->first_name = $request->first_name;
        $employee->last_name = $request->last_name;
        $employee->email = $request->email;
        $employee->phone_number = $request->phone;
        $employee->position = $request->position;
        $employee->salary = $request->salary;
        $employee->hire_date = $request->hire_date;
        $employee->permission = implode(',',$request->permissions);


        // Only update password if provided
        if ($request->filled('password')) {
            $employee->password = bcrypt($request->password);
        }

        $employee->save();

        flash('Employee Updated successfully')->success();
        return redirect()->back();
    }
    public function destroy($id)
{
    // Find the employee by ID
    $employee = Employee::findOrFail($id);

    // Ensure the employee is linked to the logged-in distributor
    if ($employee->distributor_id != auth()->user()->id) {
        flash('Unauthorized action. You can only delete your own employees.')->error();
        return redirect()->back();
    }

    // Delete the employee
    $employee->delete();

    flash('Employee deleted successfully')->success();
    return redirect()->back();
}


}
