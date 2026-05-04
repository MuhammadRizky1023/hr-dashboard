@extends('layouts.dashboard')

@section('content')

<header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6">
                <h3>Edit Payroll</h3>
                <p class="text-muted">Manage payroll data.</p>
            </div>
            <div class="col-12 col-md-6 text-end">
                <nav class="breadcrumb-header">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">Payrolls</li>
                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    
    <section class="section">
        <div class="card">

            {{-- Success --}}
            @if(session('success'))
                <div class="alert alert-success m-3">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error --}}
            @if ($errors->any())
                <div class="alert alert-danger m-3">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card-body">

                <form action="{{ route('payrolls.update', $payroll->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    {{-- Employee --}}
                    <div class="mb-3">
                        <label class="form-label">Employee</label>
                        <select name="employee_id" class="form-control">
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}"
                                    {{ old('employee_id', $payroll->employee_id) == $employee->id ? 'selected' : '' }}>
                                    {{ $employee->fullname }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Salary --}}
                    <div class="mb-3">
                        <label class="form-label">Salary</label>
                        <input type="number" name="salary" id="salary"
                               class="form-control"
                               value="{{ old('salary', $payroll->salary) }}" required>
                    </div>

                    {{-- Bonuses --}}
                    <div class="mb-3">
                        <label class="form-label">Bonuses</label>
                        <input type="number" name="bonuses" id="bonuses"
                               class="form-control"
                               value="{{ old('bonuses', $payroll->bonuses) }}" required>
                    </div>

                    {{-- Deduction --}}
                    <div class="mb-3">
                        <label class="form-label">Deduction</label>
                        <input type="number" name="deduction" id="deduction"
                               class="form-control"
                               value="{{ old('deduction', $payroll->deduction) }}" required>
                    </div>

                    {{-- Net Salary (readonly) --}}
                    <div class="mb-3">
                        <label class="form-label">Net Salary</label>
                        <input type="number" name="net_salary" id="net_salary"
                               class="form-control"
                               value="{{ $payroll->net_salary }}" readonly>
                    </div>

                    {{-- Pay Date --}}
                    <div class="mb-3">
                        <label class="form-label">Pay Date</label>
                        <input type="date" name="pay_date"
                               class="form-control"
                               value="{{ old('pay_date', $payroll->pay_date) }}" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update Payroll
                    </button>

                    <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">
                        Back
                    </a>

                </form>

            </div>
        </div>
    </section>
</div>

<script>
function calculateNetSalary() {
    let salary = parseInt(document.getElementById('salary').value) || 0;
    let bonuses = parseInt(document.getElementById('bonuses').value) || 0;
    let deduction = parseInt(document.getElementById('deduction').value) || 0;

    document.getElementById('net_salary').value = salary + bonuses - deduction;
}

// Trigger semua field
document.getElementById('salary').addEventListener('input', calculateNetSalary);
document.getElementById('bonuses').addEventListener('input', calculateNetSalary);
document.getElementById('deduction').addEventListener('input', calculateNetSalary);
</script>

@endsection