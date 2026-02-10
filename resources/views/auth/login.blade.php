@extends('layouts.guest')

@section('content')
<div class="min-h-screen bg-slate-100 flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded-2xl shadow-xl w-full max-w-md relative">
        <div class="flex justify-center mb-6 mt-4">
            <div class="bg-indigo-600 p-3 rounded-xl w-20 h-20 flex items-center justify-center">
                <span class="text-white text-2xl font-bold">SP</span>
            </div>
        </div>
        <h1 class="text-2xl font-bold text-center text-slate-800 mb-6">Absensi Pintar</h1>
        <form method="post" action="{{ route('login.attempt') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Username</label>
                <input
                    name="username"
                    value="{{ old('username') }}"
                    class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                    placeholder="Username"
                />
                @error('username')
                    <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                <input
                    type="password"
                    name="password"
                    class="w-full border p-3 rounded-lg focus:ring-2 focus:ring-indigo-500 outline-none"
                    placeholder="Password"
                />
            </div>
            <button
                type="submit"
                class="w-full bg-indigo-600 text-white py-3 rounded-lg font-semibold hover:bg-indigo-700 transition"
            >
                Sign In
            </button>
            <div class="text-xs text-slate-400 mt-4 text-center">
                Default Admin: admin / admin123
            </div>
        </form>
    </div>
</div>
@endsection
