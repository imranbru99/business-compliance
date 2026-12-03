@extends('layouts.app')
@section('title', 'Fablepoint')
@section('meta_description', 'Business Compliance at Fablepoint is how a Santiago desk opens the day: who is booked, what is owed, and what is running low.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Santiago · Local business</p>
<h1>Business Compliance</h1>
<p>Business Compliance at Fablepoint is how a Santiago desk opens the day: who is booked, what is owed, and what is running low.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Fablepoint</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Fablepoint keeps</h2>
<p class="lede">These six books are the operating record for Business Compliance. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Business Compliance</h3><p>Control, Rule reference, Passed, Job title</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Business Compliance</h3><p>Account, Phone, City, Reference</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Fablepoint</h3><p>Money record, Payer, Issued, Net</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Santiago</h3><p>Person, Role title, Shift, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Business Compliance</h3><p>Supplier, Item, Pack quantity, Last cost</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Fablepoint</h3><p>Entry, Happened, Owner, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Fablepoint Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@business-compliance.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@business-compliance.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
