@extends('layouts.app')

@section('title', 'My Tickets')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">My Tickets</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('user.tickets.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Create Ticket
        </a>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Ticket No</th>
                        <th>Category</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Created Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                    <tr>
                        <td><strong>{{ $ticket->ticket_no }}</strong></td>
                        <td>{{ $ticket->category->name ?? 'Unknown' }}</td>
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
                        <td>{{ $ticket->created_at->format('d M Y H:i') }}</td>
                        <td>
                            <a href="{{ route('tickets.show', $ticket->ticket_no) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-eye"></i> View
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <div class="text-muted"><i class="fas fa-inbox fa-2x mb-2 d-block"></i> No tickets found.</div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <div class="d-flex justify-content-end mt-3">
            {{ $tickets->links() }}
        </div>
    </div>
</div>
@endsection
