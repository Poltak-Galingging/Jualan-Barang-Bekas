@extends('layouts.admin')

@section('content')
<div class="mb-10">
    <h1 class="text-3xl font-extrabold text-slate-800">Dashboard</h1>
    <p class="text-slate-500">Ringkasan aktivitas marketplace.</p>
</div>

@if(session('success'))
<div class="mb-8 p-4 bg-green-100 border border-green-200 text-green-700 rounded-xl">
    {{ session('success') }}
</div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <p class="text-slate-400 text-sm font-medium mb-1">Total Users</p>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['total_users'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <p class="text-slate-400 text-sm font-medium mb-1">Total Products</p>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['total_products'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <p class="text-slate-400 text-sm font-medium mb-1">Total Transactions</p>
        <p class="text-3xl font-bold text-slate-800">{{ $stats['total_transactions'] }}</p>
    </div>
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-slate-100">
        <p class="text-slate-400 text-sm font-medium mb-1">Revenue</p>
        <p class="text-3xl font-bold text-blue-600">Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}</p>
    </div>
</div>
@endsection
