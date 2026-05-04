<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Department;
use App\Models\Presence;

class EmployeeController  extends controller {
    public function index(){
        $employees = Employee::all();
        return view('employees.index', compact('employees'));
    }
    public function create(){
        $departments = Department::all();
        $roles = Role::all();
        return view('employees.create', compact('departments', 'roles'));
        
    }
    public function store(Request $request){
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'required|string|max:15',
            'address' => 'nullable|required',
            'birth_date' => 'required|date',
            'hire_date' => 'required|date',
            'department_id' => 'required',
            'role_id' => 'required',
            'status' => 'required',
            'salary' => 'required'
        ]);
        Employee::create($request->all());
        return redirect()->route('employees.create')->with('success','Employee created successfully');
    }
    public function  show($id){
        $employee = Employee::findOrFail($id);
        $present = Presence::where('employee_id', $id)
            ->where('status', 'present')
            ->count();
        $leave = Presence::where('employee_id', $id)
            ->where('status', 'leave')
            ->count();
        $absent = Presence::where('employee_id', $id)
            ->where('status', 'absent')
            ->count();
        return view('employees.show', compact('employee', 'present', 'leave', 'absent'));
    }
    public function edit($id){
        $employee = Employee::findOrFail($id);
        $departments = Department::all();
        $roles = Role::all();
        
        return view('employees.edit', compact('employee', 'departments', 'roles'));
    }
    public function update(Request $request, $id){
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'required|string|max:15',
            'address' => 'nullable|required',
            'birth_date' => 'required|date',
            'hire_date' => 'required|date',
            'department_id' => 'required',
            'role_id' => 'required',
            'status' => 'required',
            'salary' => 'required'
        ]);
        $employee = Employee::findOrFail($id);
        $employee->update($request->all());
        return redirect()->route('employees.index')->with('success', 'Employee update successfully');
    }
    public function destroy($id){
        $employee = Employee::findOrFail($id);
        $employee->delete();
         return redirect()->route('employees.index')->with('success', 'Employee delete successfully');

    }
}