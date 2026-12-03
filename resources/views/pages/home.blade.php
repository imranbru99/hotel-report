@extends('layouts.app')
@section('title', 'Primemill')
@section('meta_description', 'Primemill\'s Hotel Report is the hospitality record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Berlin · Hospitality</p>
<h1>Hotel Report</h1>
<p>Primemill\'s Hotel Report is the hospitality record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Primemill</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Primemill keeps</h2>
<p class="lede">These six books are the operating record for Hotel Report. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Report</h3><p>Folio, Room, Checked in, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Report</h3><p>Guest, Folio, Nights, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primemill</h3><p>Money record, Due, Net, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Person, Hourly rate, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Report</h3><p>Supplier, Pack quantity, Preferred, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primemill</h3><p>Entry, Location, Follow up, What happened</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Primemill Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@hotel-report.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@hotel-report.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
