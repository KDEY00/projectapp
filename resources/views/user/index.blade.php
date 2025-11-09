@extends('layouts.app')

@section('content')
<h2>Users</h2>

@if($users->count())
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Code</th>
            <th>Name</th>
            <th>Email</th>
            <th>Position</th>
            <th>Department</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @foreach($users as $user)
        <tr>
            <td>{{ $user->user_code }}</td>
            <td>{{ $user->user_name }}</td>
            <td>{{ $user->user_email }}</td>
            <td>{{ $user->user_position }}</td>
            <td>{{ $user->user_department }}</td>
            <td>
                <a href="{{ route('user.show', $user) }}" class="btn btn-info btn-sm">View</a>
                <a href="{{ route('user.edit', $user) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('user.destroy', $user) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Delete this user?')">Delete</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
{{ $users->links() }}
@else
    <p>No users found.</p>
@endif
@endsection
