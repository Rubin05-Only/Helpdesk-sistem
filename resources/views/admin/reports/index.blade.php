@extends('layouts.app')

@section('title', 'Reports & Analytics')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Reports & Analytics</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <form action="{{ route('admin.reports.export.excel') }}" method="GET" class="me-2">
            <!-- Hidden inputs to forward current filter to export -->
            <input type="hidden" name="start_date" value="{{ request('start_date') }}">
            <input type="hidden" name="end_date" value="{{ request('end_date') }}">
            <input type="hidden" name="technician_id" value="{{ request('technician_id') }}">
            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <button type="submit" class="btn btn-sm btn-success">
                <i class="fas fa-file-excel"></i> Export Excel
            </button>
        </form>
        <form action="{{ route('admin.reports.export.pdf') }}" method="GET">
            <input type="hidden" name="start_date" value="{{ request('start_date') }}">
            <input type="hidden" name="end_date" value="{{ request('end_date') }}">
            <input type="hidden" name="technician_id" value="{{ request('technician_id') }}">
            <input type="hidden" name="category_id" value="{{ request('category_id') }}">
            <input type="hidden" name="status" value="{{ request('status') }}">
            <button type="submit" class="btn btn-sm btn-danger">
                <i class="fas fa-file-pdf"></i> Export PDF
            </button>
        </form>
    </div>
</div>

<!-- Filters -->
<div class="card shadow-sm mb-4">
    <div class="card-body bg-light">
        <form action="{{ route('admin.reports') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-2">
                <label class="form-label fw-bold">Start Date</label>
                <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">End Date</label>
                <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Technician</label>
                <select name="technician_id" class="form-select">
                    <option value="">All Technicians</option>
                    @foreach($technicians as $tech)
                        <option value="{{ $tech->id }}" {{ request('technician_id') == $tech->id ? 'selected' : '' }}>{{ $tech->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="WAITING" {{ request('status') == 'WAITING' ? 'selected' : '' }}>WAITING</option>
                    <option value="IN_PROGRESS" {{ request('status') == 'IN_PROGRESS' ? 'selected' : '' }}>IN_PROGRESS</option>
                    <option value="PENDING" {{ request('status') == 'PENDING' ? 'selected' : '' }}>PENDING</option>
                    <option value="DONE" {{ request('status') == 'DONE' ? 'selected' : '' }}>DONE</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100"><i class="fas fa-search me-1"></i> Generate</button>
            </div>
        </form>
    </div>
</div>

<!-- KPIs -->
<div class="row mb-4">
    <div class="col">
        <div class="card bg-primary text-white text-center h-100 py-2">
            <h6 class="text-uppercase mb-0">Total Tickets</h6>
            <h3 class="mb-0 fw-bold">{{ $kpi['total'] }}</h3>
        </div>
    </div>
    <div class="col">
        <div class="card bg-danger text-white text-center h-100 py-2">
            <h6 class="text-uppercase mb-0">Waiting</h6>
            <h3 class="mb-0 fw-bold">{{ $kpi['waiting'] }}</h3>
        </div>
    </div>
    <div class="col">
        <div class="card bg-warning text-dark text-center h-100 py-2">
            <h6 class="text-uppercase mb-0">In Progress</h6>
            <h3 class="mb-0 fw-bold">{{ $kpi['in_progress'] }}</h3>
        </div>
    </div>
    <div class="col">
        <div class="card bg-info text-white text-center h-100 py-2">
            <h6 class="text-uppercase mb-0">Pending</h6>
            <h3 class="mb-0 fw-bold">{{ $kpi['pending'] }}</h3>
        </div>
    </div>
    <div class="col">
        <div class="card bg-success text-white text-center h-100 py-2">
            <h6 class="text-uppercase mb-0">Resolved</h6>
            <h3 class="mb-0 fw-bold">{{ $kpi['done'] }}</h3>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row mb-4">
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Ticket Status Distribution</div>
            <div class="card-body p-4 d-flex justify-content-center">
                <canvas id="statusChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white fw-bold">Tickets by Category</div>
            <div class="card-body p-4 d-flex justify-content-center">
                <canvas id="categoryChart" style="max-height: 250px;"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Data Table Summary -->
<div class="card shadow-sm">
    <div class="card-header bg-white fw-bold">Filtered Tickets ({{ $tickets->count() }})</div>
    <div class="card-body">
        <div class="table-responsive" style="max-height: 400px; overflow-y: auto;">
            <table class="table table-sm table-hover align-middle">
                <thead class="table-light position-sticky top-0">
                    <tr>
                        <th>Ticket No</th>
                        <th>User</th>
                        <th>Category</th>
                        <th>Urgency</th>
                        <th>Status</th>
                        <th>Technician</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tickets as $ticket)
                    <tr>
                        <td><a href="{{ route('tickets.show', $ticket->ticket_no) }}" target="_blank">{{ $ticket->ticket_no }}</a></td>
                        <td>{{ $ticket->user->name }}</td>
                        <td>{{ $ticket->category->name ?? '-' }}</td>
                        <td>{{ $ticket->urgency }}</td>
                        <td>
                            @if($ticket->status == 'WAITING')
                                <span class="badge bg-danger">WAITING</span>
                            @elseif($ticket->status == 'IN_PROGRESS')
                                <span class="badge bg-warning text-dark">IN PG</span>
                            @elseif($ticket->status == 'PENDING')
                                <span class="badge bg-info">PENDING</span>
                            @elseif($ticket->status == 'DONE')
                                <span class="badge bg-success">DONE</span>
                            @endif
                        </td>
                        <td>{{ $ticket->support->name ?? '-' }}</td>
                        <td>{{ $ticket->created_at->format('d M y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No records found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Status Chart (Bar)
        var ctxStatus = document.getElementById('statusChart').getContext('2d');
        new Chart(ctxStatus, {
            type: 'bar',
            data: {
                labels: {!! json_encode($statusChart['labels']) !!},
                datasets: [{
                    label: 'Tickets',
                    data: {!! json_encode($statusChart['data']) !!},
                    backgroundColor: [
                        'rgba(220, 53, 69, 0.7)',  // Danger (Waiting)
                        'rgba(255, 193, 7, 0.7)',  // Warning (In Progress)
                        'rgba(13, 202, 240, 0.7)', // Info (Pending)
                        'rgba(25, 135, 84, 0.7)'   // Success (Done)
                    ],
                    borderColor: [
                        'rgba(220, 53, 69, 1)',
                        'rgba(255, 193, 7, 1)',
                        'rgba(13, 202, 240, 1)',
                        'rgba(25, 135, 84, 1)'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { stepSize: 1 } }
                },
                plugins: {
                    legend: { display: false }
                }
            }
        });

        // Category Chart (Doughnut)
        var ctxCat = document.getElementById('categoryChart').getContext('2d');
        new Chart(ctxCat, {
            type: 'doughnut',
            data: {
                labels: {!! json_encode($categoryChart['labels']) !!},
                datasets: [{
                    data: {!! json_encode($categoryChart['data']) !!},
                    backgroundColor: [
                        '#0d6efd', '#6610f2', '#6f42c1', '#d63384', 
                        '#dc3545', '#fd7e14', '#ffc107', '#198754', '#20c997', '#0dcaf0'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right' }
                }
            }
        });
    });
</script>
@endpush
@endsection
