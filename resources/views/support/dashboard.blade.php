@extends('layouts.app')

@section('title', 'IT Support Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">IT Support Dashboard</h1>
</div>

<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card bg-danger text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Waiting Tickets</h6>
                        <h2 class="mb-0">0</h2>
                    </div>
                    <div class="h1 mb-0"><i class="fas fa-exclamation-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-warning text-dark h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">My Tasks (In Progress)</h6>
                        <h2 class="mb-0">0</h2>
                    </div>
                    <div class="h1 mb-0"><i class="fas fa-tools"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Pending</h6>
                        <h2 class="mb-0">0</h2>
                    </div>
                    <div class="h1 mb-0"><i class="fas fa-pause-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Resolved (Today)</h6>
                        <h2 class="mb-0">0</h2>
                    </div>
                    <div class="h1 mb-0"><i class="fas fa-check-double"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-danger text-white">
        <i class="fas fa-bell me-1"></i> New "Waiting" Tickets
    </div>
    <div class="card-body">
        <p class="text-muted">Tickets that need attention immediately.</p>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Ticket No</th>
                        <th>User</th>
                        <th>Category</th>
                        <th>Urgency</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="6" class="text-center">No waiting tickets found.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
