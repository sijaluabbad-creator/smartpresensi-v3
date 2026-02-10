<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;

class LandingController extends Controller
{
    public function index()
    {
        $profile = SchoolProfile::query()->first();

        return view('landing', [
            'profile' => $profile,
        ]);
    }
}
