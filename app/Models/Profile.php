<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    use HasFactory;

    // Table name (optional if it matches plural of model)
    protected $table = 'profiles';

    // Mass assignable fields
    protected $fillable = [
        'first_name',
        'last_name',
        'phone',
        'address',
        'birthdate',
        'user_id', // only if you're linking to users
    ];
}
