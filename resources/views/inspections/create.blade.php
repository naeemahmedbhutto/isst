@extends('layouts.app')

@section('title', 'Technical & Safety Inspection Form')
@section('page-title', 'Technical & Safety Inspection Form')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <span class="card-title">Inspection Surveillance Safety Technical — Inspection Form &amp; A-to-Z Checklist</span>
            <div style="font-size: 12px; color: var(--sts-muted); margin-top: 4px;">
                Fill in the details below. Data is saved to the database for QR verification and official A4 printing.
            </div>
        </div>
        <a href="{{ route('inspections.index') }}" class="btn btn-outline btn-sm">View All Certificates</a>
    </div>

    <form method="POST" action="{{ route('inspections.store') }}" enctype="multipart/form-data">
        @csrf

        @include('inspections.partials.form-fields')

        <div style="margin-top: 24px; display: flex; gap: 12px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 28px; font-size: 15px;">
                Save &amp; Generate Certificate + Checklist
            </button>
            <a href="{{ route('inspections.index') }}" class="btn btn-outline" style="padding: 12px 20px;">
                Cancel
            </a>
        </div>
    </form>
</div>

@include('inspections.partials.dmy-date-script')
@endsection
