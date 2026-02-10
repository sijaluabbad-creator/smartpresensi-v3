<?php

namespace App\Http\Controllers;

use App\Models\SchoolProfile;
use Illuminate\Http\Request;

class SchoolProfileController extends Controller
{
    public function index()
    {
        $profile = SchoolProfile::query()->first();

        return view('profile.index', [
            'profile' => $profile,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'npsn' => ['required', 'string'],
            'address' => ['required', 'string'],
            'principal' => ['required', 'string'],
            'phone' => ['nullable', 'string'],
            'email' => ['nullable', 'string'],
            'website' => ['nullable', 'string'],
            'vision' => ['nullable', 'string'],
            'mission' => ['nullable', 'string'],
            'logo' => ['nullable', 'file', 'image', 'max:512'],
        ]);

        $profile = SchoolProfile::query()->first();
        if (!$profile) {
            $profile = SchoolProfile::create($data);
        }

        $logoData = $profile->logo;
        if ($request->hasFile('logo')) {
            $logoData = 'data:' . $request->file('logo')->getMimeType() . ';base64,' . base64_encode(file_get_contents($request->file('logo')->getRealPath()));
        }

        $profile->update([
            'name' => $data['name'],
            'npsn' => $data['npsn'],
            'address' => $data['address'],
            'principal' => $data['principal'],
            'phone' => $data['phone'] ?? null,
            'email' => $data['email'] ?? null,
            'website' => $data['website'] ?? null,
            'vision' => $data['vision'] ?? null,
            'mission' => $data['mission'] ?? null,
            'logo' => $logoData,
        ]);

        return back();
    }
}
