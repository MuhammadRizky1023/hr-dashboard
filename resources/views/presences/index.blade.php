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
                <h3>Presences</h3>
                <p class="text-muted">Monitor presences data.</p>
            </div>
        </div>
    </div>
    
    <section class="section">
        <div class="card">
            <div class="card-body">

                <div class="d-flex">
                    <a href="{{ route('presences.create') }}" class="btn btn-primary mb-3 ms-auto">
                        New Presence
                    </a>
                </div>

                {{-- Success Message --}}
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                {{-- Error Message --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Check-in</th>
                            <th>Check-out</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($presences as $presence)
                            <tr>
                                <td>
                                    {{ $presence->employee->fullname ?? '-' }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($presence->check_in)->format('d M Y H:i') }}
                                </td>

                                <td>
                                    {{ \Carbon\Carbon::parse($presence->check_out)->format('d M Y H:i') }}
                                </td>

                                <td>
                                    @switch($presence->status)
                                        @case('leave')
                                            <span class="text-warning">Leave</span>
                                            @break
                                        @case('present')
                                            <span class="text-success">Present</span>
                                            @break
                                        @case('absent')
                                            <span class="text-danger">Absent</span>
                                            @break
                                        @default
                                            <span class="text-secondary">{{ $presence->status }}</span>
                                    @endswitch
                                </td>

                                <td class="text-end">
                                    @if(session('role') == 'HR')
                                        <a href="{{ route('presences.edit', $presence->id) }}" 
                                           class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('presences.destroy', $presence->id) }}" 
                                              method="POST" 
                                              style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Delete this data?')">
                                                Delete
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

            </div>
        </div>
    </section>
</div>

@endsection