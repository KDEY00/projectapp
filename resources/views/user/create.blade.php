@extends('layouts.app')

@section('content')
<h2>Create User</h2>
<form action="{{ route('user.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="user_name" class="form-control" value="{{ old('user_name') }}" required>
    </div>
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="user_email" class="form-control" value="{{ old('user_email') }}" required>
    </div>
    <div class="mb-3">
        <label>Position</label>
        <input type="text" name="user_position" class="form-control" value="{{ old('user_position') }}" required>
    </div>
    <div class="mb-3">
        <label>Department</label>
        <input type="text" name="user_department" class="form-control" value="{{ old('user_department') }}" required>
    </div>
    <button type="submit" class="btn btn-success">Save</button>
    <a href="{{ route('user.index') }}" class="btn btn-secondary">Cancel</a>
</form>
@endsection
