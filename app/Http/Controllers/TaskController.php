<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Employee;
class TaskController extends Controller {
    public function index (){
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
    }
    public function create(){
        $employees = Employee::all();
        return view('tasks.create', compact('employees'));
    }
     public function store (Request $request){
        $validate = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required',
            'due_date' => 'required|date',
            'status' => 'required|string'
        ]);
        Task::create($validate);
        return redirect()->route('tasks.index')->with('success', 'Task Create Successfully');
    }
    public function edit(Task $task){
        $employees = Employee::all();

        return view('tasks.edit', compact('task', 'employees'));
    }
    public function update(Request $request, Task $task){
        $validate = $request->validate([
            'title' => 'required|string|max:255',
            'assigned_to' => 'required',
            'due_date' => 'required|date',
            'status' => 'required|string',
            'description' => 'nullable|string',
        ]);
        $task->update($validate);
        return redirect()->route('tasks.index')->with('success', 'Task updated Successfully');
    }
    public function done (int $id){
        $task = Task::find($id);
        $task->update(['status' => 'done']);
        return redirect()->route('tasks.index')->with('success', 'Task marked done');
    }
     public function pending(int $id){
        $task = Task::find($id);
        $task->update(['status' => 'pending']);
        return redirect()->route('tasks.index')->with('success', 'Task marked pending');
    }
    public function show(Task $task){
        return view('tasks.show', compact('task'));
    }
    public function destroy(Task $task) {
        $task->delete();
         return redirect()->route('tasks.index')->with('success', 'Task marked done');
    }
}
