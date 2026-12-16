@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Inspection Operations Dashboard')

@section('content')
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-label">Total Inspections</div>
        <div class="stat-value">{{ $totalCount }}</div>
    </div>
    <div class="stat-card success">
        <div class="stat-label">Passed / Safe</div>
        <div class="stat-value">{{ $passedCount }}</div>
    </div>
    <div class="stat-card gold">
        <div class="stat-label">Conditional</div>
        <div class="stat-value">{{ $conditionalCount }}</div>
    </div>
    <div class="stat-card danger">
        <div class="stat-label">Failed / Unsafe</div>
        <div class="stat-value">{{ $failedCount }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Recent Inspection Reports</span>
        <a href="{{ route('inspections.index') }}" class="btn btn-outline btn-sm">View All Reports</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Ref No.</th>
                    <th>Date</th>
                    <th>Service Category</th>
                    <th>Client</th>
                    <th>Equipment / Asset</th>
                    <th>Result</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentInspections as $item)
                    <tr>
                        <td><strong>{{ $item->reference_no }}</strong></td>
                        <td>{{ optional($item->inspection_date)->format('Y-m-d') ?? '—' }}</td>
                        <td>{{ $item->service_category }}</td>
                        <td>{{ $item->client_name }}</td>
                        <td>{{ $item->equipment_name }}</td>
                        <td>
                            <span class="badge badge-{{ strtolower($item->overall_status ?? 'passed') }}">
                                {{ $item->overall_status ?? 'Passed' }}
                            </span>
                        </td>
                        <td style="white-space: nowrap;">
                            <a href="{{ route('inspections.show', $item) }}" class="btn btn-outline btn-sm">View</a>
                            <a href="{{ route('inspections.print', $item) }}" target="_blank" class="btn btn-primary btn-sm">Print</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--sts-muted); padding: 24px;">
                            No inspection reports recorded yet. Click "+ Fill Inspection Form" to create one.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
