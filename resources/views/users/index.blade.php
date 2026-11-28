@extends('layouts.app')
@section('title', 'User Accounts')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Staff directory</p><h1>User Accounts</h1><p class="subtle">The people behind your store's daily operations.</p></div><a class="button secondary" href="{{ route('home') }}">Back to dashboard</a></div>
<section class="card table-card" aria-labelledby="user-heading">
    <div class="section-head"><h2 id="user-heading">Store user accounts</h2><span class="count">{{ count($users) }} records</span></div>
    <div class="table-wrap"><table aria-label="User accounts"><thead><tr><th scope="col">User ID</th><th scope="col">Full name</th><th scope="col">Username</th></tr></thead><tbody>
    @foreach($users as $user)
        <tr><td class="mono">#{{ data_get($user, 'id') }}</td><td><div class="person"><span class="avatar" aria-hidden="true">{{ mb_substr(data_get($user, 'full_name'), 0, 1) }}</span><span class="name">{{ data_get($user, 'full_name') }}</span></div></td><td class="mono">{{ data_get($user, 'username') }}</td></tr>
    @endforeach
    @if(count($users) === 0)
        <tr><td class="empty" colspan="3">No user accounts are available.</td></tr>
    @endif
    </tbody></table></div>
    <div class="table-note">Staff directory · {{ count($users) }} {{ count($users) === 1 ? 'account' : 'accounts' }}</div>
</section>
@endsection
