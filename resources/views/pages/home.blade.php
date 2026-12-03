@extends('layouts.app')
@section('title', 'Ivoryfield')
@section('meta_description', 'Open Ivoryfield when the salon in Jakarta needs Salon Inventory handled beside payroll, vendors, and the week\'s cash.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Jakarta · Salon and wellness</p>
<h1>Salon Inventory</h1>
<p>Open Ivoryfield when the salon in Jakarta needs Salon Inventory handled beside payroll, vendors, and the week\'s cash.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Ivoryfield</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Ivoryfield keeps</h2>
<p class="lede">These six books are the operating record for Salon Inventory. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Salon Inventory</h3><p>SKU, Bin, Unit cost, Expiry</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Salon Inventory</h3><p>Account, Contact, Owner, Handler</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Ivoryfield</h3><p>Payer, Due, Net, Late fee</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Jakarta</h3><p>Role title, Hourly rate, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Salon Inventory</h3><p>Item, Pack quantity, Supplier contact, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Ivoryfield</h3><p>Location, Follow up, What happened, Visible to the team</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Ivoryfield Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@salon-inventory.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@salon-inventory.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
