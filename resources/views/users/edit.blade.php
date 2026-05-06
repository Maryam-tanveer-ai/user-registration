@extends('users.layout')

@section('content')

<h4 class="mb-4">Update User Details</h4>

<form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        <!-- Name -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" 
                   value="{{ $user->name }}" required>
        </div>

        <!-- Email -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" 
                   value="{{ $user->email }}" required>
        </div>
    </div>

    <div class="row">
        <!-- CNIC -->
        <div class="col-md-6 mb-3">
            <label class="form-label">CNIC</label>
            <input type="text" name="cnic" class="form-control" 
                   value="{{ $user->cnic }}" required>
        </div>

        <!-- Telephone -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="telephone" class="form-control" 
                   value="{{ $user->telephone }}" required>
        </div>
    </div>

    <!-- Comments -->
    <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea name="comments" rows="3" class="form-control">{{ $user->comments }}</textarea>
    </div>

    <!-- Profile Image -->
    <div class="mb-3">
        <label class="form-label">Profile Image</label><br>

        @if(!empty($user->profile_picture))
            <img src="{{ asset('uploads/'.$user->profile_picture) }}" 
                 width="55" height="55" class="rounded shadow-sm mb-2">
        @endif

        <input type="file" name="profile_picture" class="form-control" accept="image/*">
    </div>

    <!-- Buttons -->
    <div class="mt-4">
        <button type="submit" class="btn btn-primary px-4">Save Changes</button>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

</form>

@endsection