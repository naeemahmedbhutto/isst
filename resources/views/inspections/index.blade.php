@extends('layouts.app')

@section('title', 'Inspection Reports')
@section('page-title', 'Inspection Reports')

@section('content')
<div class="card">
    <form method="GET" action="{{ route('inspections.index') }}" style="display: flex; flex-wrap: wrap; gap: 12px; align-items: end;">
        <div class="form-group" style="flex: 1; min-width: 220px;">
            <label for="search">Search</label>
            <input type="text" id="search" name="search" value="{{ request('search') }}" placeholder="Ref No, Client, Equipment, or Location...">
        </div>
        <div class="form-group" style="width: 180px;">
            <label for="status">Result Status</label>
            <select id="status" name="status">
                <option value="">All Statuses</option>
                <option value="Passed" {{ request('status') === 'Passed' ? 'selected' : '' }}>Passed</option>
                <option value="Conditional" {{ request('status') === 'Conditional' ? 'selected' : '' }}>Conditional</option>
                <option value="Failed" {{ request('status') === 'Failed' ? 'selected' : '' }}>Failed</option>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ route('inspections.index') }}" class="btn btn-outline">Reset</a>
    </form>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">All Inspection Records ({{ $inspections->total() }})</span>
        <a href="{{ route('inspections.create') }}" class="btn btn-gold btn-sm">+ New Inspection</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Ref No.</th>
                    <th>Date</th>
                    <th>Service Category</th>
                    <th>Client &amp; Location</th>
                    <th>Equipment / Asset</th>
                    <th>Inspector</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($inspections as $item)
                    <tr>
                        <td><strong>{{ $item->reference_no }}</strong></td>
                        <td>{{ optional($item->inspection_date)->format('Y-m-d') ?? '—' }}</td>
                        <td>{{ $item->service_category }}</td>
                        <td>
                            <strong>{{ $item->client_name }}</strong><br>
                            <small style="color: var(--sts-muted);">{{ $item->site_location }}</small>
                        </td>
                        <td>{{ $item->equipment_name }}</td>
                        <td>{{ $item->inspector_name }}</td>
                        <td>
                            <span class="badge badge-{{ strtolower($item->overall_status ?? 'passed') }}">
                                {{ $item->overall_status ?? 'Passed' }}
                            </span>
                        </td>
                        <td style="white-space: nowrap;">
                            <a href="{{ route('inspections.show', $item) }}" class="btn btn-outline btn-sm">View</a>
                            <a href="{{ route('inspections.print', $item) }}" target="_blank" class="btn btn-primary btn-sm">Print</a>
                            <a href="{{ route('inspections.edit', $item) }}" class="btn btn-outline btn-sm">Edit</a>
                            <form method="POST" action="{{ route('inspections.destroy', $item) }}" style="display: inline;" onsubmit="return confirm('Delete this inspection report?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" style="text-align: center; color: var(--sts-muted); padding: 24px;">
                            No inspection records found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div style="margin-top: 16px;">
        {{ $inspections->links() }}
    </div>
</div>
@endsection
