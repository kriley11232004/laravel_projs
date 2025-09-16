<?php

use App\Models\Profile;
use Illuminate\Http\Request;

Route::get('/profiles', function () {
    return Profile::all();
});

Route::post('/profiles', function (Request $request) {
    return Profile::create($request->all());
});
