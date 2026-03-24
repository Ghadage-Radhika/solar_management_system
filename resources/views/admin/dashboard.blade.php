<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard - Solar Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #f5f7fa; }
        .card-summary { border-radius: 12px; transition: 0.3s; }
        .card-summary:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.08); }
        .table-hover tbody tr:hover { background-color: #fff8e1; }
        .badge-status { padding:6px 10px; font-size: 12px; }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-warning px-4">
    <span class="navbar-brand fw-bold">☀ Admin Dashboard</span>

    <div class="d-flex align-items-center">
        <span class="me-3 fw-semibold">Welcome, {{ Auth::user()->name }}</span>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-dark btn-sm">Logout</button>
        </form>
    </div>
</nav>

<div class="container mt-4">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- ERROR MESSAGE --}}
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <!-- Summary Cards -->
    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card card-summary p-3 text-center bg-white shadow-sm">
                <h6>Total Plants</h6>
                <h3 class="fw-bold text-warning">{{ $plants->count() }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-summary p-3 text-center bg-white shadow-sm">
                <h6>Total Users</h6>
                <h3 class="fw-bold text-primary">{{ $totalUsers }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-summary p-3 text-center bg-white shadow-sm">
                <h6>Total Accountants</h6>
                <h3 class="fw-bold text-info">{{ $totalAccountants }}</h3>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-summary p-3 text-center bg-white shadow-sm">
                <h6>Total Admins</h6>
                <h3 class="fw-bold text-danger">{{ $totalAdmins }}</h3>
            </div>
        </div>

    </div>

    <!-- Energy Total -->
    <div class="card p-4 mb-4 text-center shadow-sm">
        <h5>Total Monthly Energy Generation</h5>
        <h2 class="fw-bold text-success">{{ $plants->sum('energy_monthly') }} kWh</h2>
    </div>

    <!-- ADD BUTTONS -->
    <div class="d-flex justify-content-end mb-3">
        <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#addPlantModal">
            + Add Plant
        </button>

        <a href="{{ route('admin.reports') }}" class="btn btn-dark me-2">
            View Reports
        </a>
    </div>

    <!-- Chart -->
    <div class="card p-4 mb-4 shadow-sm">
        <h5 class="mb-3">Monthly Energy Generation (Plant Wise)</h5>
        <canvas id="energyChart" height="90"></canvas>
    </div>

    <!-- Manage Plants -->
    <div class="card p-4 mb-4 shadow-sm">
        <h5 class="mb-3">All Solar Plants</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-warning text-center">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>User</th>
                        <th>Capacity (kW)</th>
                        <th>Energy Monthly</th>
                        <th>Status</th>
                        <th width="170">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($plants as $index => $plant)
                    <tr class="text-center">
                        <td>{{ $index+1 }}</td>
                        <td>{{ $plant->plant_name }}</td>
                        <td>{{ $plant->user->name ?? '-' }}</td>
                        <td>{{ $plant->capacity }}</td>
                        <td>{{ $plant->energy_monthly }} kWh</td>
                        <td>
                            @if($plant->maintenance_status == 'active')
                                <span class="badge bg-success badge-status">Active</span>
                            @elseif($plant->maintenance_status == 'under maintenance')
                                <span class="badge bg-warning badge-status">Maintenance</span>
                            @else
                                <span class="badge bg-danger badge-status">Offline</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('admin.plants.edit',$plant->id) }}" 
                               class="btn btn-warning btn-sm">Edit</a>

                            <form action="{{ route('admin.plants.destroy',$plant->id) }}" 
                                  method="POST" 
                                  style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    onclick="return confirm('Delete this plant?')"
                                    class="btn btn-danger btn-sm">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Manage Users -->
    <div class="card p-4 mb-4 shadow-sm">
        <h5 class="mb-3">All Users</h5>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-warning text-center">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered</th>
                        <th width="170">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($users as $index => $user)
                    <tr class="text-center">
                        <td>{{ $index+1 }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @if($user->role == 'admin')
                                <span class="badge bg-danger">Admin</span>
                            @elseif($user->role == 'accountant')
                                <span class="badge bg-info">Accountant</span>
                            @else
                                <span class="badge bg-secondary">User</span>
                            @endif
                        </td>
                        <td>{{ $user->created_at->format('d M Y') }}</td>
                        <td>
                            @if($user->role !== 'admin')
                                <a href="{{ route('admin.users.edit',$user->id) }}" 
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form action="{{ route('admin.users.destroy',$user->id) }}" 
                                      method="POST" 
                                      style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        onclick="return confirm('Delete this user?')"
                                        class="btn btn-danger btn-sm">
                                        Delete
                                    </button>
                                </form>
                            @else
                                <span class="badge bg-dark">Protected</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>

</div>

<!-- ADD PLANT MODAL -->
<div class="modal fade" id="addPlantModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.plants.store') }}">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5>Add New Plant</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="plant_name" class="form-control mb-2" placeholder="Plant Name" required>

                    <select name="user_id" class="form-control mb-2" required>
                        <option value="">Select User</option>
                        @foreach($users as $user)
                            @if($user->role == 'user')
                                <option value="{{ $user->id }}">{{ $user->name }}</option>
                            @endif
                        @endforeach
                    </select>

                    <input type="number" name="capacity" class="form-control mb-2" placeholder="Capacity (kW)" required>

                    <input type="number" name="energy_monthly" class="form-control mb-2" placeholder="Energy Monthly (kWh)" required>

                    <select name="maintenance_status" class="form-control">
                        <option value="active">Active</option>
                        <option value="under maintenance">Under Maintenance</option>
                        <option value="offline">Offline</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Save Plant</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ADD USER MODAL -->
<div class="modal fade" id="addUserModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf
                <div class="modal-header bg-primary text-white">
                    <h5>Add New User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="name" class="form-control mb-2" placeholder="Name" required>
                    <input type="email" name="email" class="form-control mb-2" placeholder="Email" required>
                    <input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

                    <select name="role" class="form-control">
                        <option value="user">User</option>
                        <option value="accountant">Accountant</option>
                    </select>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-primary">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Chart JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const ctx = document.getElementById('energyChart');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartLabels) !!},
            datasets: [{
                label: 'Energy Generated (kWh)',
                data: {!! json_encode($chartData) !!},
                backgroundColor: '#ffc107'
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
</script>

</body>
</html>