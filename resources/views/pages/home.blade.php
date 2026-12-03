@extends('layouts.app')
@section('title', 'Vividbarn')
@section('meta_description', 'Paris is where Vividbarn put Wholesale KPI. The desk covers the sale, the work, the stock, and the staff rota.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Wholesale</p>
<h1>Wholesale KPI</h1>
<p>Paris is where Vividbarn put Wholesale KPI. The desk covers the sale, the work, the stock, and the staff rota.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Vividbarn</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Vividbarn keeps</h2>
<p class="lede">These six books are the operating record for Wholesale KPI. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Wholesale KPI</h3><p>Order number, Account, Priority, Tax</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Wholesale KPI</h3><p>Account, Contact, Channel, Quantity</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Vividbarn</h3><p>Reference, Chase on, Late fee, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Station, Emergency contact, Language, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Wholesale KPI</h3><p>Supplier SKU, Next delivery, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Vividbarn</h3><p>Next step, Extra note, Time, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Vividbarn Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@wholesale-kpi.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@wholesale-kpi.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
