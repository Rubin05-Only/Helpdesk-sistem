<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use App\Models\User;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TicketsExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function dashboard()
    {
        $totalTickets = Ticket::count();
        $waitingTickets = Ticket::where('status', 'WAITING')->count();
        $pendingTickets = Ticket::where('status', 'PENDING')->count();
        $resolvedTickets = Ticket::where('status', 'DONE')
                                 ->whereMonth('closed_at', Carbon::now()->month)
                                 ->count();

        // Get Active Technicians KPI
        $technicians = User::whereHas('role', function($q){
            $q->whereIn('name', ['IT_SUPPORT', 'ADMIN']);
        })->withCount([
            'tickets as active_tickets_count' => function ($query) {
                $query->whereIn('status', ['IN_PROGRESS', 'PENDING']);
            },
            'tickets as resolved_month_count' => function ($query) {
                $query->where('status', 'DONE')->whereMonth('closed_at', now()->month);
            }
        ])->get();

        return view('admin.dashboard', compact(
            'totalTickets', 'waitingTickets', 'pendingTickets', 'resolvedTickets', 'technicians'
        ));
    }

    public function index(Request $request)
    {
        $query = Ticket::with(['user', 'category', 'support']);

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }
        if ($request->filled('technician_id')) {
            $query->where('assigned_to', $request->technician_id);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tickets = $query->orderBy('created_at', 'desc')->get();

        // KPIs
        $kpi = [
            'total' => $tickets->count(),
            'done' => $tickets->where('status', 'DONE')->count(),
            'pending' => $tickets->where('status', 'PENDING')->count(),
            'in_progress' => $tickets->where('status', 'IN_PROGRESS')->count(),
            'waiting' => $tickets->where('status', 'WAITING')->count(),
        ];

        // Chart Data: Status Distribution
        $statusChart = [
            'labels' => ['WAITING', 'IN_PROGRESS', 'PENDING', 'DONE'],
            'data' => [
                $kpi['waiting'],
                $kpi['in_progress'],
                $kpi['pending'],
                $kpi['done']
            ]
        ];

        // Chart Data: Category Distribution
        $categoriesStat = $tickets->groupBy('category_id')->map->count();
        $categoriesList = Category::pluck('name', 'id');
        
        $categoryChart = [
            'labels' => [],
            'data' => []
        ];
        
        foreach($categoriesStat as $catId => $count) {
            $categoryChart['labels'][] = $categoriesList[$catId] ?? 'Unknown';
            $categoryChart['data'][] = $count;
        }

        // Dropdown Data
        $technicians = User::whereHas('role', function($q) { $q->whereIn('name', ['IT_SUPPORT', 'ADMIN']); })->get();
        $categories = Category::all();

        return view('admin.reports.index', compact('tickets', 'kpi', 'statusChart', 'categoryChart', 'technicians', 'categories'));
    }

    public function exportExcel(Request $request)
    {
        $query = Ticket::with(['user', 'category', 'support'])->orderBy('created_at', 'desc');
        $this->applyFilters($query, $request);
        $tickets = $query->get();

        return Excel::download(new TicketsExport($tickets), 'tickets_report_' . date('Ymd_His') . '.xlsx');
    }

    public function exportPdf(Request $request)
    {
        $query = Ticket::with(['user', 'category', 'support'])->orderBy('created_at', 'desc');
        $this->applyFilters($query, $request);
        $tickets = $query->get();

        // Count KPIs for PDF
        $kpi = [
            'total' => $tickets->count(),
            'done' => $tickets->where('status', 'DONE')->count(),
            'pending' => $tickets->where('status', 'PENDING')->count(),
            'in_progress' => $tickets->where('status', 'IN_PROGRESS')->count(),
            'waiting' => $tickets->where('status', 'WAITING')->count(),
        ];

        $pdf = Pdf::loadView('admin.reports.pdf', compact('tickets', 'kpi'));
        return $pdf->download('tickets_report_' . date('Ymd_His') . '.pdf');
    }

    private function applyFilters($query, Request $request)
    {
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [
                Carbon::parse($request->start_date)->startOfDay(),
                Carbon::parse($request->end_date)->endOfDay()
            ]);
        }
        if ($request->filled('technician_id')) {
            $query->where('assigned_to', $request->technician_id);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
    }
}
