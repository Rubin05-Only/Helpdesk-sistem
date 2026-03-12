@extends('layouts.app')

@section('title', 'Ticket Details: ' . $ticket->ticket_no)

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        Ticket: {{ $ticket->ticket_no }}
        @if($ticket->status == 'WAITING')
            <span class="badge bg-danger fs-5 align-middle ms-2">WAITING</span>
        @elseif($ticket->status == 'IN_PROGRESS')
            <span class="badge bg-warning text-dark fs-5 align-middle ms-2">IN PROGRESS</span>
        @elseif($ticket->status == 'PENDING')
            <span class="badge bg-info fs-5 align-middle ms-2">PENDING</span>
        @elseif($ticket->status == 'DONE')
            <span class="badge bg-success fs-5 align-middle ms-2">DONE</span>
        @endif
    </h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="javascript:history.back()" class="btn btn-sm btn-outline-secondary">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <!-- Main Ticket Info -->
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold d-flex justify-content-between align-items-center">
                <span><i class="fas fa-info-circle text-primary me-1"></i> Problem Description</span>
                <span class="text-muted small">Created: {{ $ticket->created_at->format('d M Y, H:i') }}</span>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-sm-3 text-muted fw-bold">User:</div>
                    <div class="col-sm-9">{{ $ticket->user->name }} <span class="badge bg-light text-dark ms-1">{{ $ticket->division }}</span></div>
                </div>
                <div class="row mb-4">
                    <div class="col-sm-3 text-muted fw-bold">Category:</div>
                    <div class="col-sm-9">{{ $ticket->category->name ?? 'N/A' }}</div>
                </div>
                <div class="row mb-4">
                    <div class="col-sm-3 text-muted fw-bold">Urgency:</div>
                    <div class="col-sm-9">
                        @if($ticket->urgency == 'Critical')
                            <span class="badge bg-danger"><i class="fas fa-exclamation-triangle"></i> Critical</span>
                        @elseif($ticket->urgency == 'High')
                            <span class="badge bg-warning text-dark">High</span>
                        @elseif($ticket->urgency == 'Medium')
                            <span class="badge bg-info">Medium</span>
                        @else
                            <span class="badge bg-secondary">Low</span>
                        @endif
                    </div>
                </div>
                <hr>
                <div class="mb-4">
                    <h6 class="fw-bold">Description</h6>
                    <div class="p-3 bg-light rounded text-break" style="white-space: pre-wrap;">{{ $ticket->description }}</div>
                </div>

                @if($ticket->attachments->count() > 0)
                    <h6 class="fw-bold mt-4"><i class="fas fa-paperclip"></i> Initial Attachments ({{ $ticket->attachments->count() }})</h6>
                    <div class="row g-2">
                        @foreach($ticket->attachments as $attachment)
                            <div class="col-auto">
                                <a href="{{ asset('storage/' . $attachment->file_path) }}" target="_blank" class="btn btn-outline-secondary btn-sm">
                                    <i class="fas fa-file-download"></i> {{ Str::limit($attachment->file_name, 20) }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Right Sidebar: Assignments & Actions -->
    <div class="col-lg-4 mb-4">
        
        <!-- Assignment Card -->
        <div class="card shadow-sm mb-4">
            <div class="card-header bg-white fw-bold">
                <i class="fas fa-user-cog text-primary me-1"></i> Processing Info
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="text-muted d-block small fw-bold">Assigned Technician:</span>
                    @if($ticket->assigned_to)
                        <div class="d-flex align-items-center mt-1">
                            <div class="bg-primary text-white rounded-circle d-flex justify-content-center align-items-center me-2" style="width: 40px; height: 40px; font-weight: bold;">
                                {{ strtoupper(substr($ticket->support->name, 0, 1)) }}
                            </div>
                            <div>
                                <span class="d-block fw-bold">{{ $ticket->support->name }}</span>
                                <span class="d-block small text-muted">Taken: {{ $ticket->taken_at ? $ticket->taken_at->format('d M y H:i') : 'N/A' }}</span>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-warning mb-0 p-2 text-center">
                            <i class="fas fa-exclamation-circle"></i> Unassigned
                        </div>
                    @endif
                </div>
                
                @if($ticket->closed_at)
                    <div class="mb-0">
                        <span class="text-muted d-block small fw-bold">Closed At:</span>
                        <span class="badge bg-success">{{ $ticket->closed_at->format('d M Y, H:i') }}</span>
                    </div>
                @endif
            </div>
            
            <!-- IT Support Action: Take Ticket -->
            @if($ticket->status === 'WAITING' && !$ticket->assigned_to && (Auth::user()->isSupport() || Auth::user()->isAdmin()))
                <div class="card-footer bg-light p-3 border-top-0">
                    <form action="{{ route('tickets.take', $ticket->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 fw-bold fs-5 shadow-sm" style="padding: 15px;">
                            <i class="far fa-hand-paper me-2"></i> TAKE TICKET
                        </button>
                    </form>
                </div>
            @endif
        </div>

        <!-- IT Support Action: Update Status (Only assigned tech or admin) -->
        @if($ticket->assigned_to === Auth::id() || Auth::user()->isAdmin())
            @if($ticket->status !== 'DONE' || Auth::user()->isAdmin())
            <div class="card shadow-sm border-primary">
                <div class="card-header bg-primary text-white fw-bold">
                    <i class="fas fa-edit me-1"></i> Update Ticket Status
                </div>
                <div class="card-body">
                    <form action="{{ route('tickets.update_status', $ticket->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="status" class="form-label fw-bold small">Change Status To</label>
                            <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                <option value="IN_PROGRESS" {{ current($ticket->status) == 'IN_PROGRESS' || $ticket->status == 'IN_PROGRESS' ? 'selected' : '' }}>IN PROGRESS</option>
                                <option value="PENDING" {{ $ticket->status == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                                <option value="DONE" {{ $ticket->status == 'DONE' ? 'selected' : '' }}>DONE</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="note" class="form-label fw-bold small">Worklog Note <span class="text-danger">*</span></label>
                            <textarea name="note" id="note" class="form-control @error('note') is-invalid @enderror" rows="3" required placeholder="Describe what you did..."></textarea>
                            @error('note') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="mb-3">
                            <label for="attachment" class="form-label fw-bold small">Proof / Attachment (Optional)</label>
                            <input class="form-control form-control-sm @error('attachment') is-invalid @enderror" type="file" id="attachment" name="attachment" accept=".jpg,.jpeg,.png,.pdf">
                            @error('attachment') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <button type="submit" class="btn btn-primary w-100 fw-bold">
                            <i class="fas fa-save me-1"></i> Update Status
                        </button>
                    </form>
                </div>
            </div>
            @else
                <div class="alert alert-success fs-5 text-center">
                    <i class="fas fa-check-circle d-block fa-2x mb-2"></i>
                    Ticket Resolved
                </div>
            @endif
        @endif
    </div>
</div>

<!-- History Log -->
<div class="card shadow-sm mb-5 mt-4">
    <div class="card-header bg-white fw-bold">
        <i class="fas fa-history text-primary me-1"></i> History Log
    </div>
    <div class="card-body">
        <div class="position-relative">
            <!-- Timeline Line -->
            <div class="position-absolute h-100 bg-secondary" style="left: 20px; width: 2px; opacity: 0.2;"></div>
            
            @forelse($ticket->histories->sortByDesc('created_at') as $history)
            <div class="mb-4 position-relative ps-5">
                <!-- Timeline Dot -->
                <div class="position-absolute bg-primary rounded-circle border border-3 border-white shadow-sm" style="left: 15px; width: 12px; height: 12px; top: 6px;"></div>
                
                <div class="d-flex justify-content-between">
                    <div>
                        <span class="fw-bold">{{ $history->user->name ?? 'System' }}</span>
                        <span class="text-muted ms-2">
                            changed status from 
                            <span class="badge bg-light text-dark border">{{ $history->from_status ?? 'NULL' }}</span> 
                            to 
                            <span class="badge bg-light text-dark border">{{ $history->to_status }}</span>
                        </span>
                    </div>
                    <div class="text-muted small">
                        {{ $history->created_at->format('d M Y, H:i') }}
                    </div>
                </div>
                
                @if($history->note)
                <div class="mt-2 p-3 bg-light rounded text-break border-start border-3 border-primary">
                    <i class="fas fa-comment-dots text-muted me-2"></i> {{ $history->note }}
                </div>
                @endif
            </div>
            @endforeach
        </div>
    </div>
</div>

@push('styles')
<style>
/* Add timeline styles if needed */
</style>
@endpush
@endsection
