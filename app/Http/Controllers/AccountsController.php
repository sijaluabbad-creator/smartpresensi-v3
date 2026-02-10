<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AccountsController extends Controller
{
    public function index(Request $request)
    {
        $classes = SchoolClass::query()->get();
        $users = User::query()->orderBy('name')->get();

        return view('accounts.index', [
            'users' => $users,
            'classes' => $classes,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string'],
            'username' => ['required', 'string', 'unique:users,username'],
            'password' => ['required', 'string', 'min:3'],
            'role' => ['required', 'string'],
            'assigned_class_id' => ['nullable', 'integer'],
        ]);

        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'assigned_class_id' => $data['role'] === 'WALI_KELAS' ? $data['assigned_class_id'] : null,
        ]);

        return back();
    }

    public function delete(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'integer'],
        ]);

        $target = User::query()->find($data['user_id']);
        $current = $request->user();

        if (!$target || $target->username === 'admin' || $target->id === $current->id) {
            return back();
        }

        $target->delete();

        return back();
    }
}
