<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Payroll;

class PayrollController extends Controller {

   public function index(){
     $payrolls = Payroll::with('employee')->get();
     return view('payrolls.index', compact('payrolls'));
   }

   public function create(){
     $employees = Employee::all();
     return view('payrolls.create', compact('employees'));
   }

   public function store(Request $request){
     $validated = $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'salary' => 'required|numeric',
        'bonuses' => 'required|numeric',
        'deductions' => 'required|numeric',
        'pay_date' => 'required|date'
     ]);

     $validated['net_salary'] =
        $validated['salary']
        - $validated['deductions']
        + $validated['bonuses'];

     Payroll::create($validated);

     return redirect()->route('payrolls.index')
        ->with('success', 'Payroll created successfully');
   }

   public function edit(Payroll $payroll){
     $employees = Employee::all();
     return view('payrolls.edit', compact('payroll', 'employees'));
   }

   public function update(Request $request, Payroll $payroll){
     $validated = $request->validate([
        'employee_id' => 'required|exists:employees,id',
        'salary' => 'required|numeric',
        'bonuses' => 'required|numeric',
        'deductions' => 'required|numeric',
        'pay_date' => 'required|date'
     ]);

     $validated['net_salary'] =
        $validated['salary']
        - $validated['deductions']
        + $validated['bonuses'];

     $payroll->update($validated);

     return redirect()->route('payrolls.index')
        ->with('success', 'Payroll updated successfully');
   }

   public function show(Payroll $payroll){
     return view('payrolls.show', compact('payroll'));
   }

   public function destroy(Payroll $payroll){
     $payroll->delete();

     return redirect()->route('payrolls.index')
        ->with('success', 'Payroll deleted successfully');
   }
}