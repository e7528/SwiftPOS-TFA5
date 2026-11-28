@extends('layouts.app')
@section('title', 'Customer Accounts')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Account directory</p><h1>Customer Accounts</h1><p class="subtle">Customer identities and contact information, at a glance.</p></div><a class="button secondary" href="{{ route('home') }}">Back to dashboard</a></div>
<section class="card table-card" aria-labelledby="customer-heading">
    <div class="section-head"><h2 id="customer-heading">Registered customers</h2><span class="count">{{ count($customers) }} records</span></div>
    <div class="table-wrap"><table aria-label="Customer accounts"><thead><tr><th scope="col">Account ID</th><th scope="col">Full name</th><th scope="col">Email address</th><th scope="col">Phone number</th></tr></thead><tbody>
    @foreach($customers as $customer)
        <tr><td class="mono">#{{ data_get($customer, 'id') }}</td><td><div class="person"><span class="avatar" aria-hidden="true">{{ mb_substr(data_get($customer, 'full_name'), 0, 1) }}</span><span class="name">{{ data_get($customer, 'full_name') }}</span></div></td><td>{{ data_get($customer, 'email') }}</td><td>{{ data_get($customer, 'phone') ?: 'Not provided' }}</td></tr>
    @endforeach
    @if(count($customers) === 0)
        <tr><td class="empty" colspan="4">No customer accounts are available.</td></tr>
    @endif
    </tbody></table></div>
    <div class="table-note">Customer directory · {{ count($customers) }} {{ count($customers) === 1 ? 'account' : 'accounts' }}</div>
</section>
@endsection
