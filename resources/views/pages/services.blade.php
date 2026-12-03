@extends('layouts.app')
@section('title', 'Hotel Report')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<h1>Six books</h1>
<p>Primemill\'s Hotel Report is the hospitality record: a customer, a job, a price, and the person who did the work.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Hotel Report</h3><p>Folio, Room, Checked in, Due</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Hotel Report</h3><p>Guest, Folio, Nights, Due</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Primemill</h3><p>Money record, Due, Net, Receipt sent</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Berlin</h3><p>Person, Hourly rate, Hours this week, Active</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Hotel Report</h3><p>Supplier, Pack quantity, Preferred, Ships from</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Primemill</h3><p>Entry, Location, Follow up, What happened</p></div></a></div>
</div></section>
@endsection
