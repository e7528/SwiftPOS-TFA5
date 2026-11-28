@extends('layouts.app')
@section('title', 'Terminal Dashboard')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Retail workspace</p><h1>Terminal Dashboard</h1><p class="subtle">Your customers, your team, and the tools to keep your store connected.</p></div><span class="pill">{{ now()->format('D, M j, Y') }}</span></div>
<div class="stats">
    <section class="stat"><div class="stat-label">Total customers</div><div class="stat-number">{{ $customerCount }}</div><div class="stat-foot good">Registered customer accounts</div></section>
    <section class="stat"><div class="stat-label">Assigned staff</div><div class="stat-number">{{ $userCount }}</div><div class="stat-foot blue">Store user accounts</div></section>
    <section class="stat"><div class="stat-label">Architecture</div><div class="stat-number">MVC</div><div class="stat-foot">Laravel application</div></section>
    <section class="stat"><div class="stat-label">Workspace</div><div class="stat-number">SwiftPOS</div><div class="stat-foot">Built for everyday retail</div></section>
</div>
<div class="grid">
    <section class="card shortcut"><div class="tile" aria-hidden="true">C</div><div><h2>Customer Accounts</h2><p class="subtle">Find registered clients, contact details, and customer identifiers in one place.</p><a class="button" href="{{ route('customers.index') }}">Open customer directory &rarr;</a></div></section>
    <section class="card shortcut"><div class="tile" aria-hidden="true">U</div><div><h2>User Accounts</h2><p class="subtle">Browse your store's staff directory and their assigned account usernames.</p><a class="button secondary" href="{{ route('users.index') }}">Open user directory &rarr;</a></div></section>
</div>
@endsection
