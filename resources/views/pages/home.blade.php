@extends('layouts.app')
@section('title', 'Quarryhouse')
@section('meta_description', 'Manufacturing KPI is the operating desk Quarryhouse uses in Sao Paulo for manufacturing work: customers, stock, money, and the people on the plant.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Sao Paulo · Manufacturing</p>
<h1>Manufacturing KPI</h1>
<p>Manufacturing KPI is the operating desk Quarryhouse uses in Sao Paulo for manufacturing work: customers, stock, money, and the people on the plant.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Quarryhouse</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Quarryhouse keeps</h2>
<p class="lede">These six books are the operating record for Manufacturing KPI. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Manufacturing KPI</h3><p>Work order, Batch, Good quantity, Reference</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Manufacturing KPI</h3><p>Account, Contact, City, Owner</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Quarryhouse</h3><p>Payer, Issued, Paid, Method</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Sao Paulo</h3><p>Role title, Shift, Station, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Manufacturing KPI</h3><p>Item, Pack quantity, Last cost, Next delivery</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Quarryhouse</h3><p>Owner, Follow up, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Quarryhouse Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@manufacturing-kpi.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@manufacturing-kpi.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
