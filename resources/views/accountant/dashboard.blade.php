<!DOCTYPE html>
<html>
<head>
    <title>Accountant Dashboard - Solar Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f7fa; }
        .card-summary { border-radius: 10px; transition: transform 0.3s; }
        .card-summary:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .table-hover tbody tr:hover { background-color: #fff3cd; }
        .btn-add { background-color: #ffc107; color: #212529; font-weight: 600; }
        .btn-add:hover { background-color: #e0a800; color: #fff; }
        .btn-export { background-color: #17a2b8; color: #fff; }
        .btn-export:hover { background-color: #138496; color: #fff; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-warning px-4">
    <span class="navbar-brand mb-0 h1">☀ Accountant Dashboard</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-dark btn-sm">Logout</button>
    </form>
</nav>

<div class="container mt-4">

    <!-- Welcome -->
    <div class="mb-4">
        <h2>Welcome, <span class="text-dark">{{ Auth::user()->name }}</span></h2>
        <p class="text-muted">Here’s a quick overview of your solar plants.</p>
    </div>

    <!-- Dashboard Summary -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card card-summary p-3 text-center bg-white">
                <h5>Total Plants</h5>
                <h2>{{ $plants->count() }}</h2>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card card-summary p-3 text-center bg-white">
                <h5>Total Monthly Energy Generated (kWh)</h5>
                <h2>{{ $plants->sum('energy_monthly') }}</h2>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <form method="GET" action="{{ route('accountant.dashboard') }}" class="row g-3 mb-3">
        <div class="col-md-3">
            <input type="text" name="site_name" class="form-control" placeholder="Filter by Site Name" value="{{ request('site_name') }}">
        </div>
        <div class="col-md-3">
            <select name="maintenance_status" class="form-control">
                <option value="">All Status</option>
                <option value="active" {{ request('maintenance_status')=='active' ? 'selected' : '' }}>Active</option>
                <option value="under maintenance" {{ request('maintenance_status')=='under maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                <option value="offline" {{ request('maintenance_status')=='offline' ? 'selected' : '' }}>Offline</option>
            </select>
        </div>
        <div class="col-md-2">
            <input type="date" name="from_date" class="form-control" value="{{ request('from_date') }}">
        </div>
        <div class="col-md-2">
            <input type="date" name="to_date" class="form-control" value="{{ request('to_date') }}">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-add w-50">Apply</button>
            <a href="{{ route('accountant.dashboard') }}" class="btn btn-secondary w-50">Reset</a>
        </div>
    </form>

    <!-- Action Buttons -->
    <div class="mb-3 d-flex gap-2">
        <a href="{{ route('accountant.dashboard.export', request()->all()) }}" class="btn btn-export">Export CSV</a>
        <a href="{{ route('accountant.dashboard.print', request()->all()) }}" target="_blank" class="btn btn-warning">Print View</a>
    </div>

    <!-- Plants Table -->
    <div class="card shadow-sm">
        <div class="card-body">
            @if($plants->count() > 0)
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="table-warning">
                        <tr>
                            <th>#</th>
                            <th>Plant Name</th>
                            <th>Location</th>
                            <th>Capacity (kW)</th>
                            <th>Installation Date</th>
                            <th>Energy Daily (kWh)</th>
                            <th>Energy Monthly (kWh)</th>
                            <th>Maintenance Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($plants as $index => $plant)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $plant->plant_name }}</td>
                            <td>{{ $plant->location }}</td>
                            <td>{{ $plant->capacity }}</td>
                            <td>{{ $plant->installation_date ? \Carbon\Carbon::parse($plant->installation_date)->format('d M Y') : '-' }}</td>
                            <td>{{ $plant->energy_daily }}</td>
                            <td>{{ $plant->energy_monthly }}</td>
                            <td>{{ ucfirst($plant->maintenance_status) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
                <p class="text-muted">No plant records found.</p>
            @endif
        </div>
    </div>
    
</div>
<br />
 <!-- Maintenance Status Chart -->
<div class="card shadow-sm mb-4" style="max-width: 400px; margin:auto;">
    <div class="card-body">
        <h5 class="card-title text-center">Maintenance Status Overview</h5>
        <canvas id="maintenanceChart" height="150"></canvas>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('maintenanceChart').getContext('2d');

    const statusCounts = {
        active: {{ $plants->where('maintenance_status','active')->count() }},
        under_maintenance: {{ $plants->where('maintenance_status','under maintenance')->count() }},
        offline: {{ $plants->where('maintenance_status','offline')->count() }},
    };

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Active', 'Under Maintenance', 'Offline'],
            datasets: [{
                label: 'Maintenance Status',
                data: [statusCounts.active, statusCounts.under_maintenance, statusCounts.offline],
                backgroundColor: ['#28a745','#ffc107','#dc3545'],
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>