@extends('layouts.app')

@section('title', 'Edit Inspection: ' . $inspection->reference_no)
@section('page-title', 'Edit Certificate: ' . $inspection->reference_no)

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <span class="card-title">Update Certificate &amp; Technical Inspection Checklist</span>
            <div style="font-size: 12px; color: var(--sts-muted); margin-top: 4px;">
                Certificate Reference: <strong>{{ $inspection->reference_no }}</strong>
            </div>
        </div>
        <div style="display: flex; gap: 8px;">
            <a href="{{ route('inspections.print', $inspection) }}" target="_blank" class="btn btn-primary btn-sm">Print Full Report</a>
            <a href="{{ route('inspections.show', $inspection) }}" class="btn btn-outline btn-sm">Back to View</a>
        </div>
    </div>

    <form method="POST" action="{{ route('inspections.update', $inspection) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        @include('inspections.partials.form-fields')

        <div style="margin-top: 24px; display: flex; gap: 12px;">
            <button type="submit" class="btn btn-primary" style="padding: 12px 28px; font-size: 15px;">
                Update Certificate &amp; Checklist
            </button>
            <a href="{{ route('inspections.show', $inspection) }}" class="btn btn-outline" style="padding: 12px 20px;">
                Cancel
            </a>
        </div>
    </form>
</div>

@include('inspections.partials.dmy-date-script')
@endsection
