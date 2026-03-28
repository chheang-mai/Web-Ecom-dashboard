@extends('dashboard.master')

@section('site-title')
    Home page
@endsection

@section('page-main-title')
    Dashboard page
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">

    @if (Session::has('success'))
        <div class="alert alert-success text-center" id="alert">
            <strong>{{ Session::get('success') }}</strong>
        </div>
    @endif

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card shadow border-0 rounded-4 text-center p-3 bg-primary text-white">
                <h6>Total Activities</h6>
                <h3>{{ $totalActivities }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow border-0 rounded-4 text-center p-3 bg-success text-white">
                <h6>Total Users</h6>
                <h3>{{ $totalUsers }}</h3>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow border-0 rounded-4 text-center p-3 bg-warning text-dark">
                <h6>Top Activity Type</h6>
                <h4>{{ $topType->type ?? 'N/A' }}</h4>
            </div>
        </div>
    </div>

    <!-- Latest Logs Preview -->
    <div class="card shadow rounded-4 border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Latest 5 Activities</h5>
            <a href="{{ route('logactivity.index') }}" class="btn btn-sm btn-outline-primary">View Full Report</a>
        </div>
        <div class="table-responsive">
            <table class="table table-sm mb-0 table-striped">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Action</th>
                        <th>User</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($latestLogs as $log)
                        <tr>
                            <td>{{ $log->title }}</td>
                            <td>{{ $log->type }}</td>
                            <td>{{ $log->action }}</td>
                            <td>{{ $log->name }}</td>
                            <td>{{ $log->created_at->format('Y-m-d H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center">No activity yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
