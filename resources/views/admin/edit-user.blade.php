@extends('layouts.app')

@section('content')

<div class="card shadow p-4">
<h4 class="mb-4">Edit User</h4>

<form method="POST" action="{{ route('admin.users.update',$user->id) }}">
@csrf

<div class="row">

<div class="col-md-6 mb-3">
<label>Name</label>
<input type="text" name="name" class="form-control"
value="{{ $user->name }}" required>
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="{{ $user->email }}" required>
</div>

<div class="col-md-6 mb-3">
<label>Role</label>
<select name="role" class="form-control">
<option value="user" {{ $user->role=='user'?'selected':'' }}>User</option>
<option value="accountant" {{ $user->role=='accountant'?'selected':'' }}>Accountant</option>
</select>
</div>

</div>

<button class="btn btn-warning">Update</button>
<a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Back</a>

</form>
</div>

@endsection