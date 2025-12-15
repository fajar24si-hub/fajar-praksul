@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('breadcrumb')
    <li class="breadcrumb-item active">Dashboard</li>
@endsection

@section('content')
<div class="row">
    <!-- Stat Cards -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase text-muted mb-2">Total Users</h6>
                        <h2 class="mb-0">1,254</h2>
                        <p class="text-success mb-0">
                            <i class="fas fa-arrow-up me-1"></i> 12.5%
                        </p>
                    </div>
                    <div class="col-auto">
                        <div class="icon-shape bg-gradient-primary text-white rounded-circle">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase text-muted mb-2">Revenue</h6>
                        <h2 class="mb-0">Rp 45.2M</h2>
                        <p class="text-success mb-0">
                            <i class="fas fa-arrow-up me-1"></i> 8.3%
                        </p>
                    </div>
                    <div class="col-auto">
                        <div class="icon-shape bg-gradient-success text-white rounded-circle">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase text-muted mb-2">Orders</h6>
                        <h2 class="mb-0">543</h2>
                        <p class="text-danger mb-0">
                            <i class="fas fa-arrow-down me-1"></i> 3.2%
                        </p>
                    </div>
                    <div class="col-auto">
                        <div class="icon-shape bg-gradient-warning text-white rounded-circle">
                            <i class="fas fa-shopping-cart"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-0 shadow-sm hover-lift">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col">
                        <h6 class="text-uppercase text-muted mb-2">Conversion</h6>
                        <h2 class="mb-0">4.8%</h2>
                        <p class="text-success mb-0">
                            <i class="fas fa-arrow-up me-1"></i> 2.1%
                        </p>
                    </div>
                    <div class="col-auto">
                        <div class="icon-shape bg-gradient-info text-white rounded-circle">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Chart -->
    <div class="col-xl-8 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0">
                <h6 class="card-title mb-0">Sales Overview</h6>
            </div>
            <div class="card-body">
                <div id="salesChart" style="min-height: 300px;"></div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="col-xl-4 mb-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent border-0">
                <h6 class="card-title mb-0">Recent Activities</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    @foreach(['User registration completed', 'Order #1234 processed', 'System backup completed', 'New product added', 'Monthly report generated'] as $activity)
                    <div class="timeline-item mb-3">
                        <div class="timeline-marker bg-primary"></div>
                        <div class="timeline-content">
                            <h6 class="mb-1">{{ $activity }}</h6>
                            <small class="text-muted">2 hours ago</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Sales Chart
    document.addEventListener('DOMContentLoaded', function() {
        var options = {
            series: [{
                name: 'Sales',
                data: [30, 40, 35, 50, 49, 60, 70, 91, 125, 110, 95, 120]
            }],
            chart: {
                height: 300,
                type: 'area',
                toolbar: {
                    show: false
                }
            },
            colors: ['#4361ee'],
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.7,
                    opacityTo: 0.3,
                    stops: [0, 90, 100]
                }
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec']
            },
            tooltip: {
                x: {
                    format: 'dd/MM/yy HH:mm'
                }
            }
        };

        var chart = new ApexCharts(document.querySelector("#salesChart"), options);
        chart.render();
    });
</script>
@endpush
