 @stack('scripts')
@extends('dashboard.master')

@section('site-title')
    Activity Report
@endsection

@section('page-main-title')
    Activity Report
@endsection

@section('content')


<div class="container-xxl flex-grow-1 container-p-y">

    {{-- ✅ Web-Sale Summary Report Section --}}
    <div class="card p-4 mb-5 shadow-sm rounded-4">
        <h4 class="mb-4">🛍️ Web-Sale Summary Report</h4>
        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <div class="card bg-light border shadow-sm p-3">
                    <h6>Total Products</h6>
                    <h3>{{ $totalProducts }}</h3>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-light border shadow-sm p-3">
                    <h6>Total Brands</h6>
                    <h3>{{ $totalBrands }}</h3>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-light border shadow-sm p-3">
                    <h6>Total News</h6>
                    <h3>{{ $totalNews }}</h3>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="card bg-light border shadow-sm p-3">
                    <h6>Total Logos</h6>
                    <h3>{{ $totalLogos }}</h3>
                </div>
            </div>
        </div>

        <div class="mt-4">
            <h6>Latest 5 Products</h6>
            <ul class="list-group">
                @foreach ($latestProducts as $product)
                    <li class="list-group-item d-flex justify-content-between align-items-center">
                        {{ $product->name }}
                        <small class="text-muted">{{ $product->created_at->format('Y-m-d') }}</small>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    {{-- ✅ Order Summary Section --}}
    <div class="card p-4 my-5 shadow-sm rounded-4">
        <h4 class="mb-4">📦 Sales Report (Web-Sale)</h4>

        <div class="row mb-4">
            <div class="col-md-6">
                <canvas id="ordersChart" height="200"></canvas>
            </div>
            <div class="col-md-6">
                <canvas id="revenueChart" height="200"></canvas>
            </div>
        </div>

        <div class="row text-center">
            <div class="col-md-6 mb-3">
                <div class="card bg-light border shadow-sm p-3">
                    <h6>Total Orders</h6>
                    <h3>{{ $totalOrders }}</h3>
                </div>
            </div>
            <div class="col-md-6 mb-3">
                <div class="card bg-light border shadow-sm p-3">
                    <h6>Total Revenue</h6>
                    <h3>${{ number_format($totalRevenue, 2) }}</h3>
                </div>
            </div>
        </div>

        {{-- ✅ Top-Selling Products --}}
        <h6 class="mt-4">🔥 Top-Selling Products</h6>
        <ul class="list-group mb-3">
            @foreach ($topProducts as $item)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $item->product->name ?? 'N/A' }}
                    <span class="badge bg-primary rounded-pill">{{ $item->total_sold }} sold</span>
                </li>
            @endforeach
        </ul>

        {{-- ✅ Recent Orders --}}
        <h6 class="mt-4">🕓 Recent Orders</h6>
        <ul class="list-group">
            @foreach ($recentOrders as $order)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    {{ $order->user->email ?? 'Guest' }} - <small>{{ $order->order_date ? $order->order_date->format('Y-m-d') : 'N/A' }}</small>
                    <span class="text-success">${{ number_format($order->total, 2) }}</span>
                </li>
            @endforeach
        </ul>
    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
   // Orders Chart (Bar) styled for market feel
const ctxOrders = document.getElementById('ordersChart').getContext('2d');
const ordersGradient = ctxOrders.createLinearGradient(0, 0, 0, 200);
ordersGradient.addColorStop(0, 'rgba(0, 200, 83, 0.7)');  // greenish top
ordersGradient.addColorStop(1, 'rgba(0, 150, 50, 0.3)');  // transparent bottom

new Chart(ctxOrders, {
    type: 'bar',
    data: {
        labels: {!! json_encode($ordersByDate->pluck('date')) !!},
        datasets: [{
            label: 'Orders by Day',
            data: {!! json_encode($ordersByDate->pluck('count')) !!},
            backgroundColor: ordersGradient,
            borderColor: 'rgba(0, 150, 50, 0.9)',
            borderWidth: 1,
            borderRadius: 4,
            hoverBackgroundColor: 'rgba(0, 200, 83, 0.9)',
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false },
            tooltip: {
                mode: 'index',
                intersect: false,
                backgroundColor: '#2c3e50',
                titleColor: '#ecf0f1',
                bodyColor: '#ecf0f1',
                cornerRadius: 4,
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#34495e',
                    maxRotation: 45,
                    minRotation: 45,
                    maxTicksLimit: 7,
                }
            },
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(52, 73, 94, 0.1)'
                },
                ticks: {
                    color: '#34495e',
                }
            }
        }
    }
});

// Revenue Chart (Line) styled for market feel
const ctxRevenue = document.getElementById('revenueChart').getContext('2d');
const revenueGradient = ctxRevenue.createLinearGradient(0, 0, 0, 200);
revenueGradient.addColorStop(0, 'rgba(46, 204, 113, 0.6)');  // green top
revenueGradient.addColorStop(1, 'rgba(46, 204, 113, 0.1)');  // transparent bottom

new Chart(ctxRevenue, {
    type: 'line',
    data: {
        labels: {!! json_encode($revenueByDate->pluck('date')) !!},
        datasets: [{
            label: 'Revenue by Day',
            data: {!! json_encode($revenueByDate->pluck('total')) !!},
            fill: true,
            backgroundColor: revenueGradient,
            borderColor: 'rgba(39, 174, 96, 1)',
            borderWidth: 2,
            pointRadius: 4,
            pointHoverRadius: 6,
            tension: 0, // sharp edges for market style
            cubicInterpolationMode: 'monotone'
        }]
    },
    options: {
        responsive: true,
        plugins: {
            tooltip: {
                backgroundColor: '#2c3e50',
                titleColor: '#ecf0f1',
                bodyColor: '#ecf0f1',
                cornerRadius: 4,
                mode: 'index',
                intersect: false,
            }
        },
        scales: {
            x: {
                grid: {
                    display: false
                },
                ticks: {
                    color: '#34495e',
                    maxRotation: 45,
                    minRotation: 45,
                    maxTicksLimit: 7,
                }
            },
            y: {
                beginAtZero: true,
                grid: {
                    color: 'rgba(52, 73, 94, 0.1)'
                },
                ticks: {
                    color: '#34495e',
                }
            }
        }
    }
});

</script>


@endsection
