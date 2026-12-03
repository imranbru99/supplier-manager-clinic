@extends('layouts.app')
@section('title', 'Atlasandco')
@section('meta_description', 'Supplier Manager Clinic is the operating desk Atlasandco uses in Casablanca for healthcare work: customers, stock, money, and the people on the clinic.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Casablanca · Healthcare</p>
<h1>Supplier Manager Clinic</h1>
<p>Supplier Manager Clinic is the operating desk Atlasandco uses in Casablanca for healthcare work: customers, stock, money, and the people on the clinic.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Atlasandco</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Atlasandco keeps</h2>
<p class="lede">These six books are the operating record for Supplier Manager Clinic. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Supplier Manager Clinic</h3><p>Chart, Clinician, Fee, Owner</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Supplier Manager Clinic</h3><p>Patient, Chart, Visits, Balance</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Atlasandco</h3><p>Reference, Chase on, Receipt sent, Issued</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Casablanca</h3><p>Phone, Hired, Active, Crew note</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Supplier Manager Clinic</h3><p>Supplier SKU, Last cost, Next delivery, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Atlasandco</h3><p>Location, File reference, Cost impact, Next step</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Atlasandco Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@supplier-manager-clinic.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@supplier-manager-clinic.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
