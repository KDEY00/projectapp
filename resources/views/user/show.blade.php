@extends('layouts.app')

@section('content')
<h2>User Details</h2>
<ul class="list-group">
    <li class="list-group-item"><strong>Code:</strong> {{ $user->user_code }}</li>
    <li class="list-group-item"><strong>Name:</strong> {{ $user->user_name }}</li>
    <li class="list-group-item"><strong>Email:</strong> {{ $user->user_email }}</li>
    <li class="list-group-item"><strong>Position:</strong> {{ $user->user_position }}</li>
    <li class="list-group-item"><strong>Department:</strong> {{ $user->user_department }}</li>
</ul>
<a href="{{ route('user.index') }}" class="btn btn-secondary mt-3">Back</a>
@endsection
