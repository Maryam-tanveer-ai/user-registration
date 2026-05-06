<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UserRegistration;

class UserController extends Controller
{
    // Display users with optional search
    public function index(Request $request)
    {
        $keyword = $request->input('search');

        $users = UserRegistration::when($keyword, function ($query) use ($keyword) {
            return $query->where('email', 'LIKE', '%' . $keyword . '%');
        })->get();

        return view('users.index', [
            'users' => $users,
            'search' => $keyword
        ]);
    }

    // Show form to create new user
    public function create()
    {
        return view('users.create');
    }

    // Store new user data
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name'      => 'required|string',
            'email'     => 'required|email|unique:userRegistration,email',
            'cnic'      => 'required',
            'telephone' => 'required',
        ]);

        // Handle file upload
        if ($request->hasFile('profile_picture')) {
            $image = $request->file('profile_picture');
            $imageName = time() . '_' . rand(100,999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $validatedData['profile_picture'] = $imageName;
        }

        UserRegistration::create($validatedData);

        return redirect()->route('users.index')
                         ->with('success', 'User added successfully!');
    }

    // Edit existing user
    public function edit($id)
    {
        $user = UserRegistration::findOrFail($id);
        return view('users.edit', ['user' => $user]);
    }

    // Update user data
    public function update(Request $request, $id)
    {
        $user = UserRegistration::findOrFail($id);

        $updatedData = $request->except('_token', '_method', 'profile_picture');

        if ($request->hasFile('profile_picture')) {
            $image = $request->file('profile_picture');
            $imageName = time() . '_' . rand(100,999) . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $imageName);
            $updatedData['profile_picture'] = $imageName;
        }

        $user->update($updatedData);

        return redirect()->route('users.index')
                         ->with('success', 'User record updated!');
    }

    // Delete user
    public function destroy($id)
    {
        $user = UserRegistration::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')
                         ->with('success', 'User removed!');
    }
}