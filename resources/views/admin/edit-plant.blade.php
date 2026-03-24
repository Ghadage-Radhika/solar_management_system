@extends('layouts.app')

@section('content')

<div class="card shadow p-4">
<h4 class="mb-4">Edit Plant</h4>

<form method="POST" action="{{ route('admin.plants.update',$plant->id) }}">
@csrf

<div class="row">

<div class="col-md-6 mb-3">
<label>Plant Name</label>
<input type="text" name="plant_name" class="form-control"
value="{{ $plant->plant_name }}" required>
</div>

<div class="col-md-6 mb-3">
<label>Location</label>
<input type="text" name="location" class="form-control"
value="{{ $plant->location }}" required>
</div>

<div class="col-md-6 mb-3">
<label>Capacity</label>
<input type="number" name="capacity" class="form-control"
value="{{ $plant->capacity }}" required>
</div>

<div class="col-md-6 mb-3">
<label>Energy Monthly</label>
<input type="number" name="energy_monthly" class="form-control"
value="{{ $plant->energy_monthly }}" required>
</div>

<div class="col-md-6 mb-3">
<label>Status</label>
<select name="maintenance_status" class="form-control">
<option value="active" {{ $plant->maintenance_status=='active'?'selected':'' }}>Active</option>
<option value="under maintenance" {{ $plant->maintenance_status=='under maintenance'?'selected':'' }}>Under Maintenance</option>
<option value="offline" {{ $plant->maintenance_status=='offline'?'selected':'' }}>Offline</option>
</select>
</div>

</div>

<button class="btn btn-warning">Update</button>
<a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Back</a>

</form>
</div>

@endsection