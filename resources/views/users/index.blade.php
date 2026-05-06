@extends('users.layout')

@section('content')

<h4 class="mb-4">Users List</h4>

<!-- Search Bar -->
<form method="GET" action="{{ route('users.index') }}" class="row g-2 mb-4">
    <div class="col-md-6">
        <input type="text" name="search" class="form-control" 
               placeholder="Search by email..." value="{{ $search ?? '' }}">
    </div>
    <div class="col-auto">
        <button type="submit" class="btn btn-primary">Find</button>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Clear</a>
    </div>
</form>

<!-- Users Table -->
<div class="table-responsive">
<table class="table table-striped table-hover align-middle">
    <thead class="table-primary">
        <tr>
            <th>#</th>
            <th>Image</th>
            <th>Name</th>
            <th>Email</th>
            <th>CNIC</th>
            <th>Contact</th>
            <th>Message</th>
            <th class="text-center">Actions</th>
        </tr>
    </thead>

    <tbody>
    @forelse($users as $user)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <!-- Profile Image -->
            <td>
                @if(!empty($user->profile_picture))
                    <img src="{{ asset('uploads/'.$user->profile_picture) }}" 
                         width="45" height="45" class="rounded shadow-sm">
                @else
                    <span class="text-muted small">No Image</span>
                @endif
            </td>

            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->cnic }}</td>
            <td>{{ $user->telephone }}</td>
            <td>{{ $user->comments }}</td>

            <!-- Actions -->
            <td class="text-center">
                <a href="{{ route('users.edit', $user->id) }}" 
                   class="btn btn-sm btn-outline-warning">
                   Edit
                </a>

                <button type="button" 
                        class="btn btn-sm btn-outline-danger"
                        onclick="deleteUser({{ $user->id }})">
                    Delete
                </button>

                <form id="form-delete-{{ $user->id }}" 
                      action="{{ route('users.destroy', $user->id) }}" 
                      method="POST" class="d-none">
                    @csrf
                    @method('DELETE')
                </form>
            </td>
        </tr>

    @empty
        <tr>
            <td colspan="8" class="text-center text-muted">No records available</td>
        </tr>
    @endforelse
    </tbody>
</table>
</div>

<!-- Delete Script -->
<script>
function deleteUser(id) {
    if (confirm('Do you really want to delete this record?')) {
        document.getElementById('form-delete-' + id).submit();
    }
}
</script>

@endsection