@extends('users.layout')

@section('content')

<h4 class="mb-4">Add New User</h4>

<form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="row">
        <!-- Name -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Full Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter name" required>
        </div>

        <!-- Email -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" placeholder="Enter email" required>
        </div>
    </div>

    <div class="row">
        <!-- CNIC -->
        <div class="col-md-6 mb-3">
            <label class="form-label">CNIC</label>
            <input type="text" name="cnic" class="form-control" placeholder="XXXXX-XXXXXXX-X" required>
        </div>

        <!-- Telephone -->
        <div class="col-md-6 mb-3">
            <label class="form-label">Contact Number</label>
            <input type="text" name="telephone" class="form-control" placeholder="03XXXXXXXXX" required>
        </div>
    </div>

    <!-- Comments -->
    <div class="mb-3">
        <label class="form-label">Message</label>
        <textarea name="comments" rows="3" class="form-control" placeholder="Write something..."></textarea>
    </div>

    <!-- Profile Picture -->
    <div class="mb-3">
        <label class="form-label">Upload Profile Image</label>
        <input type="file" name="profile_picture" class="form-control" accept="image/*">
    </div>

    <!-- Buttons -->
    <div class="mt-4">
        <button type="submit" class="btn btn-primary px-4">Submit</button>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">Back</a>
    </div>

</form>

@endsection