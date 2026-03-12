<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Category;
use App\Models\TicketHistory;
use App\Models\TicketAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class TicketController extends Controller
{
    // --- USER METHODS ---

    public function userIndex()
    {
        $tickets = Ticket::where('user_id', Auth::id())
                        ->orderBy('created_at', 'desc')
                        ->paginate(10);
        return view('user.tickets.index', compact('tickets'));
    }

    public function create()
    {
        $categories = Category::where('is_active', true)->get();
        return view('user.tickets.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'urgency' => 'required|string|in:Low,Medium,High,Critical',
            'description' => 'required|string',
            'attachments.*' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ], [
            'attachments.*.max' => 'Each file must not exceed 5 MB.',
        ]);

        if ($request->hasFile('attachments') && count($request->file('attachments')) > 5) {
            return back()->withInput()->withErrors(['attachments' => 'You can upload a maximum of 5 files.']);
        }

        DB::beginTransaction();
        try {
            $ticket = Ticket::create([
                'user_id' => Auth::id(),
                'division' => Auth::user()->division,
                'category_id' => $request->category_id,
                'urgency' => $request->urgency,
                'description' => $request->description,
                'status' => 'WAITING',
            ]);

            TicketHistory::create([
                'ticket_id' => $ticket->id,
                'from_status' => null,
                'to_status' => 'WAITING',
                'changed_by' => Auth::id(),
                'note' => 'Ticket created.',
            ]);

            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('tickets', 'public');
                    TicketAttachment::create([
                        'ticket_id' => $ticket->id,
                        'uploaded_by' => Auth::id(),
                        'file_name' => $file->getClientOriginalName(),
                        'file_path' => $path,
                        'mime_type' => $file->getMimeType(),
                        'file_size' => $file->getSize(),
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('user.tickets.index')->with('success', 'Ticket created successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'An error occurred while creating the ticket: ' . $e->getMessage()]);
        }
    }

    public function show($ticket_no)
    {
        $ticket = Ticket::with(['user', 'category', 'support', 'histories.user', 'attachments'])
                        ->where('ticket_no', $ticket_no)
                        ->firstOrFail();

        // Permission check: only owner, support, or admin can view
        if (!Auth::user()->isSupport() && !Auth::user()->isAdmin() && $ticket->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access.');
        }

        return view('shared.tickets.show', compact('ticket'));
    }

    // --- SUPPORT / ADMIN METHODS ---

    public function supportIndex(Request $request)
    {
        $query = Ticket::with(['user', 'category', 'support'])->orderBy('created_at', 'desc');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('urgency')) {
            $query->where('urgency', $request->urgency);
        }
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }

        $tickets = $query->paginate(15);
        return view('support.tickets.index', compact('tickets'));
    }

    public function takeTicket(Request $request, $id)
    {
        // Double-take prevention (Raw Query)
        $updatedRows = DB::update("
            UPDATE tickets 
            SET status = 'IN_PROGRESS', assigned_to = ?, taken_at = NOW(), updated_at = NOW() 
            WHERE id = ? AND status = 'WAITING' AND assigned_to IS NULL
        ", [Auth::id(), $id]);

        if ($updatedRows === 0) {
            $ticket = Ticket::find($id);
            if ($ticket && $ticket->assigned_to !== null) {
                return back()->with('error', 'Ticket sudah diambil oleh teknisi lain: Taken by ' . ($ticket->support->name ?? 'Unknown'));
            }
            return back()->with('error', 'Ticket cannot be taken at this time.');
        }

        TicketHistory::create([
            'ticket_id' => $id,
            'from_status' => 'WAITING',
            'to_status' => 'IN_PROGRESS',
            'changed_by' => Auth::id(),
            'note' => 'Ticket taken by IT Support.',
        ]);

        return redirect()->route('tickets.show', Ticket::find($id)->ticket_no)->with('success', 'You have successfully taken the ticket.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:IN_PROGRESS,PENDING,DONE',
            'note' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120'
        ]);

        $ticket = Ticket::findOrFail($id);
        
        // Only assigned support or Admin can update
        if ($ticket->assigned_to !== Auth::id() && !Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access.');
        }

        // Validate state transitions
        if ($ticket->status === 'DONE' && !Auth::user()->isAdmin()) {
            return back()->with('error', 'Ticket is already DONE and read-only.');
        }

        $oldStatus = $ticket->status;
        $ticket->status = $request->status;
        if ($request->status === 'DONE') {
            $ticket->closed_at = now();
        }
        $ticket->save();

        TicketHistory::create([
            'ticket_id' => $ticket->id,
            'from_status' => $oldStatus,
            'to_status' => $request->status,
            'changed_by' => Auth::id(),
            'note' => $request->note,
        ]);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $path = $file->store('tickets', 'public');
            TicketAttachment::create([
                'ticket_id' => $ticket->id,
                'uploaded_by' => Auth::id(),
                'file_name' => $file->getClientOriginalName(),
                'file_path' => $path,
                'mime_type' => $file->getMimeType(),
                'file_size' => $file->getSize(),
            ]);
        }

        return back()->with('success', 'Ticket status updated successfully.');
    }
}
