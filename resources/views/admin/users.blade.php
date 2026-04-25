@extends('layouts.admin')

@section('content')
<div class="mb-10">
    <h1 class="text-3xl font-extrabold text-slate-800">Manage Users</h1>
</div>

<div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-50 text-slate-400 text-xs font-bold uppercase tracking-wider">
            <tr>
                <th class="px-6 py-4">Nama</th>
                <th class="px-6 py-4">Email</th>
                <th class="px-6 py-4">Role</th>
                <th class="px-6 py-4">Phone</th>
                <th class="px-6 py-4">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($users as $user)
            <tr class="hover:bg-slate-50 transition-colors text-sm">
                <td class="px-6 py-4 text-slate-800 font-medium">{{ $user->nama }}</td>
                <td class="px-6 py-4 text-slate-500">{{ $user->email }}</td>
                <td class="px-6 py-4">
                    <span class="px-2 py-1 {{ $user->is_admin ? 'bg-blue-50 text-blue-600' : 'bg-slate-50 text-slate-600' }} rounded-md text-xs font-bold">
                        {{ $user->is_admin ? 'Admin' : 'User' }}
                    </span>
                </td>
                <td class="px-6 py-4 text-slate-500">{{ $user->no_hp ?? '-' }}</td>
                <td class="px-6 py-4">
                    @if($user->id !== auth()->id())
                    <form action="{{ route('admin.users.delete', $user) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
                        @csrf @method('DELETE')
                        <button class="text-red-400 hover:text-red-600 font-bold">Delete</button>
                    </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
