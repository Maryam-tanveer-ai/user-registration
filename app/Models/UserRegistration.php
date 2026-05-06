<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserRegistration extends Model
{
    // Database table
    protected $table = 'userRegistration';

    // Allowed fields for mass assignment
    protected $fillable = [
        'name',
        'email',
        'cnic',
        'telephone',
        'comments',
        'profile_picture'
    ];

    // Disable timestamps (agar tumhari table me created_at/update_at nahi hain)
    public $timestamps = false;

    // Accessor example (extra uniqueness ke liye)
    public function getUserNameAttribute()
    {
        return ucfirst($this->name);
    }
}