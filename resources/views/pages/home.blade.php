@extends('layouts.app')
@section('title', 'Boldlane')
@section('meta_description', 'For retail in Paris, Boldlane uses Customer Feedback Retail instead of a notebook, a spreadsheet, and a separate till.')
@section('content')
<section class="hero"><div class="wrap hero-inner">
<p class="eyebrow">Paris · Retail</p>
<h1>Customer Feedback Retail</h1>
<p>For retail in Paris, Boldlane uses Customer Feedback Retail instead of a notebook, a spreadsheet, and a separate till.</p>
<div class="hero-ctas">
<a class="btn btn-primary" href="/admin">Open Boldlane</a>
<a class="btn btn-ghost" href="{{ route('services') }}">The six books</a>
</div>
</div></section>
<section class="section"><div class="wrap">
<h2>What Boldlane keeps</h2>
<p class="lede">These six books are the operating record for Customer Feedback Retail. The columns are not shared with another business app.</p>
<div class="grid-3"><a class="service-tile" href="/services/record"><div class="pad"><h3>Customer Feedback Retail</h3><p>Counter, SKU, Aisle, On hand</p></div></a><a class="service-tile" href="/services/party"><div class="pad"><h3>Accounts · Customer Feedback Retail</h3><p>Shopper, Loyalty code, Visits, Spend</p></div></a><a class="service-tile" href="/services/cash"><div class="pad"><h3>Money · Boldlane</h3><p>Money record, Payer, Net, Tax</p></div></a><a class="service-tile" href="/services/crew"><div class="pad"><h3>Crew · Paris</h3><p>Person, Role title, Phone, Skill</p></div></a><a class="service-tile" href="/services/supply"><div class="pad"><h3>Suppliers · Customer Feedback Retail</h3><p>Supplier, Item, Lead days, Contract until</p></div></a><a class="service-tile" href="/services/diary"><div class="pad"><h3>Diary · Boldlane</h3><p>Entry, Happened, What happened, Witness</p></div></a></div>
</div></section>
<section class="section" style="padding-top:0"><div class="wrap">
<h2>Who signs in</h2>
<div class="grid-3">
<div class="panel"><h3>Boldlane Owner</h3><p>admin@example.com · password. Settings, users, and every book.</p></div>
<div class="panel"><h3>Lead</h3><p>manager@customer-feedback-retail.test · password. Money, crew, and suppliers.</p></div>
<div class="panel"><h3>Floor</h3><p>staff@customer-feedback-retail.test · password. The daily book and the diary.</p></div>
</div>
</div></section>
@endsection
