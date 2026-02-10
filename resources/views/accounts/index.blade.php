@extends('layouts.app')

@section('content')
<div class="bg-white rounded-xl shadow-sm border border-slate-100 p-6">
    <div class="flex items-center gap-3 mb-6 border-b pb-4">
        <div class="bg-indigo-100 p-2 rounded-lg text-indigo-600">
            <span class="font-bold">SA</span>
        </div>
        <h1 class="text-xl font-bold text-slate-800">System Accounts</h1>
    </div>

    <div class="space-y-6">
        <form method="post" action="{{ route('accounts.store') }}" class="bg-slate-50 p-6 rounded-xl border border-slate-200">
            @csrf
            <h3 class="text-md font-semibold mb-4 text-slate-700">Add New System User</h3>
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                <div class="md:col-span-3">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Display Name</label>
                    <input name="name" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. Budi" />
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Username</label>
                    <input name="username" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="e.g. petugas_pagi" />
                </div>
                <div class="md:col-span-3">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Password</label>
                    <input type="password" name="password" class="w-full p-2 border rounded text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="********" />
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Role</label>
                    <select name="role" class="w-full p-2 border rounded text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none" onchange="toggleClassSelect(this.value)">
                        @foreach(config('smartpresensi.roles') as $key => $label)
                            <option value="{{ $key }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-3" id="assign-class" style="display:none;">
                    <label class="block text-xs font-medium text-slate-500 mb-1">Assign Class</label>
                    <select name="assigned_class_id" class="w-full p-2 border rounded text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="">- Select Class -</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-1">
                    <button class="w-full bg-indigo-600 text-white p-2 rounded hover:bg-indigo-700 text-sm h-[38px] transition">Add</button>
                </div>
            </div>
        </form>

        <div class="overflow-hidden rounded-lg border border-slate-200">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-slate-500 uppercase text-xs">
                    <tr>
                        <th class="p-3">Name</th>
                        <th class="p-3">Username</th>
                        <th class="p-3">Role</th>
                        <th class="p-3">Assigned Class</th>
                        <th class="p-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-sm bg-white">
                    @foreach($users as $account)
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 font-medium flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-indigo-100 text-indigo-600 flex items-center justify-center text-xs font-bold">
                                    {{ strtoupper(substr($account->name, 0, 1)) }}
                                </div>
                                {{ $account->name }}
                            </td>
                            <td class="p-3 font-mono text-slate-600">{{ $account->username }}</td>
                            <td class="p-3">
                                <span class="px-2 py-1 rounded-full text-xs font-medium">
                                    {{ str_replace('_', ' ', $account->role) }}
                                </span>
                            </td>
                            <td class="p-3">
                                @if($account->role === 'WALI_KELAS')
                                    {{ $classes->firstWhere('id', $account->assigned_class_id)?->name ?? '-' }}
                                @else
                                    N/A
                                @endif
                            </td>
                            <td class="p-3 text-right">
                                @if($account->username !== 'admin' && $account->id !== auth()->id())
                                    <form method="post" action="{{ route('accounts.delete') }}">
                                        @csrf
                                        <input type="hidden" name="user_id" value="{{ $account->id }}" />
                                        <button class="text-red-600 hover:text-red-800 p-2">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const assignClass = document.getElementById('assign-class');
    const toggleClassSelect = (role) => {
        if (role === 'WALI_KELAS') {
            assignClass.style.display = 'block';
        } else {
            assignClass.style.display = 'none';
        }
    };
</script>
@endpush
