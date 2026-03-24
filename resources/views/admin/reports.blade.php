<!DOCTYPE html>
<html>
<head>
    <title>Admin Reports</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark px-4">
    <span class="navbar-brand">Solar Reports</span>
    <a href="{{ route('admin.dashboard') }}" class="btn btn-warning btn-sm">Back</a>
</nav>

<div class="container mt-4">

    <h4 class="mb-3">Plant Reports</h4>

    <!-- FILTER FORM -->
    <form method="GET" class="row mb-3">
        <div class="col-md-3">
            <select name="status" class="form-control">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="under maintenance">Under Maintenance</option>
                <option value="offline">Offline</option>
            </select>
        </div>

        <div class="col-md-3">
            <select name="user" class="form-control">
                <option value="">All Users</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary">Filter</button>
        </div>

        <div class="col-md-3 text-end">
            <a href="{{ route('admin.reports.export') }}" class="btn btn-success">
                Export CSV
            </a>
        </div>
    </form>

    <!-- TABLE -->
    <div class="table-responsive">
        <table class="table table-bordered text-center">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Plant</th>
                    <th>User</th>
                    <th>Capacity</th>
                    <th>Energy</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
            @foreach($plants as $index => $plant)
                <tr>
                    <td>{{ $index+1 }}</td>
                    <td>{{ $plant->plant_name }}</td>
                    <td>{{ $plant->user->name ?? '-' }}</td>
                    <td>{{ $plant->capacity }} kW</td>
                    <td>{{ $plant->energy_monthly }} kWh</td>
                    <td>{{ ucfirst($plant->maintenance_status) }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

</div>

</body>
</html>