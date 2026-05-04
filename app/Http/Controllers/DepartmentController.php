<?php
namespace App\Http\Controllers;
use App\Models\Department;
use Illuminate\Http\Request;
class DepartmentController extends Controller {
    public function index(){
        $departments = Department::all();
        return view('departments.index', compact('departments'));
    }
    public function create(){
        return  view('departments.create');
    }
    public function store(Request $request){
        $request->validate([
            'name' => 'required|string|max:25',
            'description' => 'nullable|string',
            'status' => 'required|string|max:50'
        ]);
        Department::create($request->all());
        return redirect()->route('departmets.index')->with('success', 'Department create successfully');
    }
    public function edit($id){
        $department = Department::findOrFail($id);
        return view('departments.edit', compact('department'));
    }
    public function update(Request $request, Department $department){
        $validated = $request->validate([
            'name' => 'required|string|max:25',
            'description' => 'nullable|string',
        ]);
        $department->update($validated);

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully');
    }
    public function destroy($id){
        $department = Department::findOrFail();
        $department->delete($id);
        return redirect()->route('departments.index')->with('success', 'Department deleted succcessfully');
    }
}