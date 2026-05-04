<?php
namespace App\Http\Controllers;
use App\Models\Role;
use Illuminate\Http\Request;
class RoleController extends Controller {
    public function index(){
        $roles = Role::all();
        return view('roles.index', compact('roles'));
    }
    public function create(){
        return view('roles.create');
    }
    public function store(Request $request){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable'
        ]);
        Role::create($validated);
        return redirect()->route('roles.index')->with('success', 'Role created Successfully');
    }
    public function edit($id){
        $role = Role::findOrFail($id);
        return view('roles.edit', compact('role'));
    }
    public function update(Request $request, Role $role){
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable'
        ]);
        $role->update($validated);
        return redirect()->route('roles.index')->with('success', 'Role updated Successfully');
    }
    public function destroy(Role $role){
        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role deleted Successfully');
    }
}