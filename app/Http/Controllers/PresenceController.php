<?php

namespace App\Http\Controllers;
use Carbon\Carbon;
use App\Models\Presence;
use App\Models\Employee;
use Illuminate\Http\Request;

class PresenceController extends Controller {

    public function index(){
        $presences = Presence::all();
        return view('presences.index', compact('presences'));
    }

    public function create(){
        $employees = Employee::all();
        return view('presences.create', compact('employees'));
    }

    public function store(Request $request){
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'check_in' => 'required',
            'check_out' => 'required',
            'status' => 'required|string'
        ]);
        $validated['date'] = Carbon::parse($request->check_in)->format('Y-m-d');

        Presence::create($validated);

        return redirect()->route('presences.index')
            ->with('success', 'Presence created successfully');
    }

    public function edit(Presence $presence){
        $employees = Employee::all();
        return view('presences.edit', compact('presence', 'employees'));
    }

    public function update(Request $request, Presence $presence){
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'check_in' => 'required',
            'check_out' => 'required',
            'status' => 'required|string'
        ]);
        $validated['date'] = Carbon::parse($request->check_in)->format('Y-m-d');
        $presence->update($validated);

        return redirect()->route('presences.index')
            ->with('success', 'Presence updated successfully');
    }

    public function destroy(Presence $presence){
        $presence->delete();

        return redirect()->route('presences.index')
            ->with('success', 'Presence deleted successfully');
    }
}