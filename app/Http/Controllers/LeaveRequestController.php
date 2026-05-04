<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\LeaveRequest;
use App\Models\Employee;
class LeaveRequestController extends Controller {
    public function index(){
        $leaveRequests = LeaveRequest::all();
        return view('leave-requests.index', compact('leaveRequests'));
    }
    public function create(){
        $employees = Employee::all();
        return view('leave-requests.create', compact('employees'));
    }
    public function store(Request $request){
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date'
        ]);
        $request->merge([
            'status' => 'pending'
        ]);
        LeaveRequest::create($request->all());
        return redirect()->route('leave-requests.index')->with('succes', 'Leave request created successfully');
    }
    public function edit(LeaveRequest $leaveRequest){
        $employees = Employee::all();
        $statuses = ['pending', 'approved', 'rejected'];
        return view('leave-requests.edit', compact('leaveRequest', 'employees', 'statuses'));
    }
   public function update(Request $request, LeaveRequest $leaveRequest){
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'leave_type' => 'required|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $leaveRequest->update($validated);

        return redirect()->route('leave-requests.index')
            ->with('success', 'Leave request updated successfully');
    }
    public function confirm(int $id){
        $leaveRequest = LeaveRequest::findOrFail($id);
        $leaveRequest->update([
            'status' => 'reject'
        ]);
        return redirect()->route('leave-requests.index')->with('succes', 'Leave request reject successfully');
    }
    public function reject(int $id){
        $leaveRequest = LeaveRequest::findOrFail($id);
        $leaveRequest->status = 'rejected';
        $leaveRequest->save();
        return redirect()->route('leave-requests.index')->with('success', 'Leave request rejected');
    }
    public function destroy(LeaveRequest $leaveRequest){
        $leaveRequest->delete();
        return redirect()->route('leave-requests.index')->with('succes', 'Leave request deleted successfully');
    }
}