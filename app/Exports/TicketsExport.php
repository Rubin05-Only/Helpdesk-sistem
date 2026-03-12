<?php

namespace App\Exports;

use App\Models\Ticket;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TicketsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $tickets;

    public function __construct($tickets)
    {
        $this->tickets = $tickets;
    }

    public function collection()
    {
        return $this->tickets;
    }

    public function map($ticket): array
    {
        return [
            $ticket->ticket_no,
            $ticket->user->name ?? 'Unknown',
            $ticket->division ?? '-',
            $ticket->category->name ?? '-',
            $ticket->urgency,
            $ticket->status,
            $ticket->support->name ?? 'Unassigned',
            $ticket->created_at ? $ticket->created_at->format('Y-m-d H:i') : '-',
            $ticket->taken_at ? $ticket->taken_at->format('Y-m-d H:i') : '-',
            $ticket->closed_at ? $ticket->closed_at->format('Y-m-d H:i') : '-',
        ];
    }

    public function headings(): array
    {
        return [
            'Ticket No',
            'Requester',
            'Division',
            'Category',
            'Urgency',
            'Status',
            'Assigned To',
            'Created At',
            'Taken At',
            'Closed At',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1    => ['font' => ['bold' => true]],
        ];
    }
}
