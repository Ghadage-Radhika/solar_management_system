<!DOCTYPE html>
<html>
<head>
    <title>User Dashboard - Solar Management</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }

        .card-summary {
            border-radius: 10px;
            transition: transform 0.3s;
        }

        .card-summary:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }

        .table-hover tbody tr:hover {
            background-color: #fff3cd;
        }

        .modal-header {
            background-color: #ffc107;
            color: #fff;
        }

        .btn-add {
            background-color: #ffc107;
            color: #212529;
            font-weight: 600;
        }

        .btn-add:hover {
            background-color: #e0a800;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-warning px-4">
    <span class="navbar-brand mb-0 h1">☀ User Dashboard</span>
    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-dark btn-sm">Logout</button>
    </form>
</nav>

<div class="container mt-4">

    <!-- WELCOME MESSAGE -->
    <div class="mb-4">
        <h2>Welcome, <span class="text-dark">{{ Auth::user()->name }}</span></h2>
        <p class="text-muted">Here’s a quick overview of your solar plants.</p>
    </div>

    <!-- DASHBOARD SUMMARY CARDS -->
    <div class="row mb-4">
        <div class="col-md-6 mb-3">
            <div class="card card-summary p-3 text-center bg-white">
                <h5>Total Assigned Plants</h5>
                <h2>{{ $plants->count() }}</h2>
            </div>
        </div>
        <div class="col-md-6 mb-3">
            <div class="card card-summary p-3 text-center bg-white">
                <h5>Recent Plants Added</h5>
                <h2>{{ $plants->sortByDesc('created_at')->take(5)->count() }}</h2>
            </div>
        </div>
    </div>

    <!-- ADD NEW PLANT BUTTON -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>My Solar Plants</h4>
        <button class="btn btn-add" data-bs-toggle="modal" data-bs-target="#addPlantModal">+ Add New Plant</button>
    </div>

    <!-- PLANTS TABLE -->
    <div class="card shadow-sm">
        <div class="card-body">
            @if($plants->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover">
                        <thead class="table-warning">
                            <tr>
                                <th>#</th>
                                <th>Plant/Site Name</th>
                                <th>Location</th>
                                <th>Capacity (kW)</th>
                                <th>Installation Date</th>
                                <th>Energy Daily (kWh)</th>
                                <th>Energy Monthly (kWh)</th>
                                <th>Maintenance Status</th>
                                <th>Description</th>
                                <th>Created At</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($plants->sortByDesc('created_at') as $index => $plant)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $plant->plant_name }}</td>
                                    <td>{{ $plant->location }}</td>
                                    <td>{{ $plant->capacity }}</td>
                                    <td>{{ $plant->installation_date ? \Carbon\Carbon::parse($plant->installation_date)->format('d M Y') : '-' }}</td>
                                    <td>{{ $plant->energy_daily }}</td>
                                    <td>{{ $plant->energy_monthly }}</td>
                                    <td>{{ ucfirst($plant->maintenance_status) }}</td>
                                    <td>{{ $plant->description ?? '-' }}</td>
                                    <td>{{ $plant->created_at->format('d M Y') }}</td>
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

<!-- ADD PLANT MODAL -->
<div class="modal fade" id="addPlantModal" tabindex="-1" aria-labelledby="addPlantModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Solar Plant</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="POST" action="{{ route('user.plants.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Plant/Site Name</label>
                            <input type="text" name="plant_name" class="form-control" value="{{ old('plant_name') }}" required>
                            @error('plant_name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Location</label>
                            <input type="text" name="location" class="form-control" value="{{ old('location') }}" required>
                            @error('location') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label>Capacity (kW)</label>
                            <input type="number" name="capacity" class="form-control" value="{{ old('capacity') }}" required>
                            @error('capacity') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Installation Date</label>
                            <input type="date" name="installation_date" class="form-control" value="{{ old('installation_date') }}" required>
                            @error('installation_date') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label>Maintenance Status</label>
                            <select name="maintenance_status" class="form-control" required>
                                <option value="" disabled selected>Select Status</option>
                                <option value="active" {{ old('maintenance_status')=='active' ? 'selected' : '' }}>Active</option>
                                <option value="under maintenance" {{ old('maintenance_status')=='under maintenance' ? 'selected' : '' }}>Under Maintenance</option>
                                <option value="offline" {{ old('maintenance_status')=='offline' ? 'selected' : '' }}>Offline</option>
                            </select>
                            @error('maintenance_status') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label>Energy Generated (Daily kWh)</label>
                            <input type="number" name="energy_daily" class="form-control" step="0.01" value="{{ old('energy_daily') }}" required>
                            @error('energy_daily') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label>Energy Generated (Monthly kWh)</label>
                            <input type="number" name="energy_monthly" class="form-control" step="0.01" value="{{ old('energy_monthly') }}" required>
                            @error('energy_monthly') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
                        @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <button class="btn btn-add w-100">Add Plant</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
