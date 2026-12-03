@extends('layouts.app')
@section('title', 'Anchorandco')
@section('meta_description', 'Anchorandco\'s Clinic Integration is the healthcare record: a customer, a job, a price, and the person who did the work.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Colombo · Healthcare</p>
<h1>Clinic Integration</h1>
<p>Anchorandco\'s Clinic Integration is the healthcare record: a customer, a job, a price, and the person who did the work.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Anchorandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Anchorandco keeps</h2>
<p class="lede">These six books are the operating record for Clinic Integration. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Clinic Integration</h3><p>Chart, Clinician, Fee, Priority</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Clinic Integration</h3><p>Patient, Chart, Visits, Next visit</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Anchorandco</h3><p>Reference, Chase on, Approved, Money note</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Colombo</h3><p>Skill, Review, Overtime ok, Shift</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Clinic Integration</h3><p>Supplier SKU, Next delivery, Preferred, Minimum order</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Anchorandco</h3><p>Next step, Time, What happened, Severity</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Anchorandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@clinic-integration.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@clinic-integration.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
