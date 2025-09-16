<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Profile;

class ProfileController extends Controller
{
    public function store(Request $request)
    {
        // validate
        $request->validate([
            'first_name' => 'required|string',
            'last_name' => 'required|string',
        ]);

        // save to DB
        $profile = new Profile();
        $profile->first_name = $request->first_name;
        $profile->last_name = $request->last_name;
        $profile->save();

        return response()->json([
            'message' => 'Profile saved successfully!',
            'data' => $profile
        ]);
    }
}
