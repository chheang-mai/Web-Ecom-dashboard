@extends('dashboard.master')

@section('site-title')
    Activity Report
@endsection

@section('page-main-title')
    Activity Report
@endsection

@section('content')
<div class="container-xxl flex-grow-1 container-p-y">
    <!-- Chart.js CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<div class="row  g-4">
    <!-- Pie Chart -->
    <div class="col-12 col-md-6">
        <div class="card shadow-sm rounded-4 h-100">
            <div class="card-body">
                <h5 class="card-title mb-3">Activity Types</h5>
                <canvas id="typeChart" height="200"></canvas>
            </div>
        </div>
    </div>

    <!-- Bar Chart -->
    <div class="col-12 col-md-6">
        <div class="card shadow-sm rounded-4 h-100">
            <div class="card-body">
                <h5 class="card-title mb-3">Activity Log by Date</h5>
                <canvas id="dateChart" height="200"></canvas>
            </div>
        </div>
    </div>
</div>
<script>
    // Pie Chart
    const typeCtx = document.getElementById('typeChart').getContext('2d');
new Chart(typeCtx, {
    type: 'pie',
    data: {
        labels: {!! json_encode($activitiesByType->pluck('type')) !!},
        datasets: [{
            label: 'Activities',
            data: {!! json_encode($activitiesByType->pluck('total')) !!},
            backgroundColor: [
                '#4caf50',   // Green
                '#2196f3',   // Blue
                '#ff9800',   // Orange
                '#e91e63',   // Pink
                '#9c27b0',   // Purple
                '#009688',   // Teal
                '#f44336',   // Red
                '#3f51b5',   // Indigo
                '#00bcd4',   // Cyan
                '#8bc34a'    // Light Green
            ]
        }]
    }
});


    // Bar Chart
    const dateCtx = document.getElementById('dateChart').getContext('2d');
    new Chart(dateCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($activitiesByDate->pluck('date')) !!},
            datasets: [{
                label: 'Activities per Day',
                data: {!! json_encode($activitiesByDate->pluck('total')) !!},
                backgroundColor: '#42a5f5'
            }]
        }
    });
</script>

    <div class="card p-4 mt-5">

        <h5 class="card-header">Activity Summary</h5>

        <div class="row mt-3">
            <!-- Total Activities -->
            <div class="col-md-4">
                <div class="card bg-light border rounded shadow-sm p-3">
                    <h6>Total Activities</h6>
                    <h3>{{ $totalActivities }}</h3>
                </div>
            </div>

            <!-- Activities by Type -->
            <div class="col-md-8">
                <div class="card bg-light border rounded shadow-sm p-3">
                    <h6>Activities by Type</h6>
                    <ul class="list-group">
                        @foreach ($activitiesByType as $type)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                {{ $type->type }}
                                <span class="badge bg-primary rounded-pill">{{ $type->total }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <!-- Recent Logs -->
        <div class="card mt-4 p-3">
            <h6>Recent Activity</h6>
            <table class="table">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Action</th>
                        <th>Author</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($recentActivities as $log)
                        <tr>
                            <td>{{ $log->title }}</td>
                            <td>{{ $log->type }}</td>
                            <td>{{ $log->action }}</td>
                            <td>{{ $log->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($log->created_at)->diffForHumans() }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection
