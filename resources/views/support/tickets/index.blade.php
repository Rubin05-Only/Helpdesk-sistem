@extends('layouts.app')

@section('title', 'Ticket List')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Ticket Management</h1>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body bg-light">
        <form action="{{ route('support.tickets.index') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-3">
                <label for="status" class="form-label fw-bold">Status</label>
                <select name="status" id="status" class="form-select">
                    <option value="">All Statuses</option>
                    <option value="WAITING" {{ request('status') == 'WAITING' ? 'selected' : '' }}>WAITING</option>
                    <option value="IN_PROGRESS" {{ request('status') == 'IN_PROGRESS' ? 'selected' : '' }}>IN PROGRESS</option>
                    <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                    <option value="DONE" {{ request('status') == 'DONE' ? 'selected' : '' }}>DONE</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="urgency" class="form-label fw-bold">Urgency</label>
                <select name="urgency" id="urgency" class="form-select">
                    <option value="">All Urgencies</option>
                    <option value="Critical" {{ request('urgency') == 'Critical' ? 'selected' : '' }}>Critical</option>
                    <option value="High" {{ request('urgency') == 'High' ? 'selected' : '' }}>High</option>
                    <option value="Medium" {{ request('urgency') == 'Medium' ? 'selected' : '' }}>Medium</option>
                    <option value="Low" {{ request('urgency') == 'Low' ? 'selected' : '' }}>Low</option>
                </select>
            </div>
            <div class="col-md-3">
                <label for="date" class="form-label fw-bold">Date Created</label>
                <input type="date" name="date" id="date" class="form-control" value="{{ request('date') }}">
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-filter me-1"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Ticket No</th>
                        <th>User</th>
                        <th>Category</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Assigned To</th>
                        <th>Created</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                    <tr>
                        <td><strong>{{ $ticket->ticket_no }}</strong></td>
                        <td>
                            {{ $ticket->user->name }}<br>
                            <small class="text-muted">{{ $ticket->user->division }}</small>
                        </td>
                        <td>{{ $ticket->category->name ?? 'N/A' }}</td>
                        <td>
                            @if($ticket->urgency == 'Critical')
                                <span class="badge bg-danger">Critical</span>
                            @elseif($ticket->urgency == 'High')
                                <span class="badge bg-warning text-dark">High</span>
                            @elseif($ticket->urgency == 'Medium')
                                <span class="badge bg-info">Medium</span>
                            @else
                                <span class="badge bg-secondary">Low</span>
                            @endif
                        </td>
                        <td>
                            @if($ticket->status == 'WAITING')
                                <span class="badge bg-danger">WAITING</span>
                            @elseif($ticket->status == 'IN_PROGRESS')
                                <span class="badge bg-warning text-dark">IN PROGRESS</span>
                            @elseif($ticket->status == 'PENDING')
                                <span class="badge bg-info">PENDING</span>
                            @elseif($ticket->status == 'DONE')
                                <span class="badge bg-success">DONE</span>
                            @endif
                        </td>
                        <td>
                            @if($ticket->assigned_to)
                                <span class="badge bg-light text-dark border"><i class="fas fa-user-hard-hat me-1"></i> {{ $ticket->support->name }}</span>
                            @else
                                <span class="text-muted fst-italic">Unassigned</span>
                            @endif
                        </td>
                        <td>{{ $ticket->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ route('tickets.show', $ticket->ticket_no) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                            
                            @if($ticket->status === 'WAITING' && !$ticket->assigned_to && (Auth::user()->isSupport() || Auth::user()->isAdmin()))
                                <form action="{{ route('tickets.take', $ticket->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success" onclick="return confirm('Are you sure you want to take this ticket?')">
                                        <i class="fas fa-hand-paper"></i> Take
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4 text-muted">No tickets found matching your criteria.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-end mt-3">
            {{ $tickets->withQueryString()->links() }}
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Auto refresh every 10 seconds to check for new waiting tickets or taken tickets
    setInterval(function() {
        if (!window.location.search) { // Only auto-refresh if no filters logic for simplicity
            window.location.reload();
        }
    }, 10000);
</script>
@endpush
@endsection
