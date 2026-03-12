@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a href="{{ route('user.tickets.create') }}" class="btn btn-sm btn-primary">
            <i class="fas fa-plus"></i> Create Ticket
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">My Tickets</h6>
                        <h2 class="mb-0">0</h2>
                    </div>
                    <div class="h1 mb-0"><i class="fas fa-ticket-alt"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card bg-warning text-dark h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">In Progress</h6>
                        <h2 class="mb-0">0</h2>
                    </div>
                    <div class="h1 mb-0"><i class="fas fa-spinner"></i></div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-uppercase mb-1">Resolved</h6>
                        <h2 class="mb-0">0</h2>
                    </div>
                    <div class="h1 mb-0"><i class="fas fa-check-circle"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <i class="fas fa-clock me-1"></i> Recent Tickets
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Ticket No</th>
                        <th>Category</th>
                        <th>Issue</th>
                        <th>Status</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center">No recent tickets found.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
