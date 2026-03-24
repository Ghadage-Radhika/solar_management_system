<!DOCTYPE html>
<html>
<head>
    <title>Print Energy Report</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #ffc107; }
    </style>
</head>
<body>
    <h2>Energy Report</h2>
    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Plant Name</th>
                <th>Location</th>
                <th>Capacity (kW)</th>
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
                <td>{{ $plant->energy_daily }}</td>
                <td>{{ $plant->energy_monthly }}</td>
                <td>{{ ucfirst($plant->maintenance_status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    <script>
        window.print();
    </script>
</body>
</html>
