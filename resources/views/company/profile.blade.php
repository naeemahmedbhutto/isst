@extends('layouts.app')

@section('title', 'Company & Services')
@section('page-title', 'Company Profile & Technical Services')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">INSPECTION SURVEILLANCE SAFETY TECHNICAL COMPANY FOR INSPECTION</span>
        <span class="badge badge-passed">CR No: 7055544238</span>
    </div>
    <p style="margin-bottom: 12px;">
        We are a technical services company focused on inspection, safety, engineering, and construction-related activities. Our aim is to provide reliable services while maintaining professional standards, quality, and safety.
    </p>
    <div class="form-grid" style="margin-top: 14px;">
        <div>
            <strong>Legal Structure:</strong> Single-Person Limited Liability Company<br>
            <strong>Mission:</strong> Provide reliable inspection, safety, engineering, and construction services through professional practices and quality workmanship.<br>
            <strong>Address:</strong> Wadi Laban, Makkah Road, Riyadh, Office Number 1, First Floor
        </div>
        <div>
            <strong>CEO:</strong> Abu Waleed (+966 50 372 7846)<br>
            <strong>General Manager:</strong> Abdul Aziz (+966 53 007 2322)<br>
            <strong>Manager:</strong> Engineer Adnan Bajwa (+966 59 247 2531)<br>
            <strong>Email:</strong> adnanmanager18@gmail.com
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Our 12 Core Services &amp; Construction Works</span>
        <a href="{{ route('inspections.create') }}" class="btn btn-gold btn-sm">Start Inspection Form</a>
    </div>

    <div class="services-grid">
        <div class="service-box"><span class="service-num">01</span><h3>Amusement Rides Inspection</h3><ul><li>Ride safety inspection</li><li>Mechanical component assessment</li><li>Operational safety checks</li><li>Emergency system inspection</li><li>Ride performance evaluation</li></ul></div>
        <div class="service-box"><span class="service-num">02</span><h3>Inspection Services</h3><ul><li>Technical inspection &amp; assessment</li><li>Workplace &amp; equipment inspection</li><li>Identification of potential deficiencies</li><li>Quality and safety monitoring</li></ul></div>
        <div class="service-box"><span class="service-num">03</span><h3>Infrastructure Services</h3><ul><li>Water network activities</li><li>Pipeline installation support</li><li>Underground utility works</li><li>Fiber-optic network installation &amp; maintenance</li></ul></div>
        <div class="service-box"><span class="service-num">04</span><h3>Safety &amp; Surveillance</h3><ul><li>Workplace safety monitoring</li><li>Hazard identification</li><li>Site activity supervision</li><li>Safe working practices</li></ul></div>
        <div class="service-box"><span class="service-num">05</span><h3>Entertainment Services</h3><ul><li>Entertainment event organization</li><li>Talent management &amp; development</li><li>Recreational equipment rental</li></ul></div>
        <div class="service-box"><span class="service-num">06</span><h3>Testing &amp; Laboratory Services</h3><ul><li>Physical testing</li><li>Quality certification</li><li>Food testing</li></ul></div>
        <div class="service-box"><span class="service-num">07</span><h3>Technical Inspection</h3><ul><li>Heavy equipment inspection</li><li>Technical safety checks</li><li>Equipment assessment</li></ul></div>
        <div class="service-box"><span class="service-num">08</span><h3>Environmental Testing</h3><ul><li>Environmental analysis</li><li>Water quality testing</li><li>Environmental monitoring</li></ul></div>
        <div class="service-box"><span class="service-num">09</span><h3>Machinery Inspection</h3><ul><li>Machine condition assessment</li><li>Mechanical safety checks</li><li>Operational performance testing</li></ul></div>
        <div class="service-box"><span class="service-num">10</span><h3>Soil Testing &amp; Analysis</h3><ul><li>Soil quality testing</li><li>Ground condition assessment</li><li>Soil composition analysis</li></ul></div>
        <div class="service-box"><span class="service-num">11</span><h3>Inflatable Games Inspection</h3><ul><li>Material condition inspection</li><li>Air pressure &amp; stability checks</li><li>Safety assessment</li></ul></div>
        <div class="service-box"><span class="service-num">12</span><h3>Concrete Slab Inspection</h3><ul><li>Surface quality inspection</li><li>Structural condition assessment</li><li>Concrete defect identification</li></ul></div>
    </div>
</div>
@endsection
