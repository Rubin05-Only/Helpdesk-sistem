<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_no',
        'user_id',
        'division',
        'category_id',
        'urgency',
        'description',
        'status',
        'assigned_to',
        'taken_at',
        'closed_at'
    ];

    protected $casts = [
        'taken_at' => 'datetime',
        'closed_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function support()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function histories()
    {
        return $this->hasMany(TicketHistory::class);
    }

    public function attachments()
    {
        return $this->hasMany(TicketAttachment::class);
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $prefix = 'OT-' . date('Y') . '-';
            $lastTicket = self::where('ticket_no', 'like', $prefix . '%')->orderBy('id', 'desc')->first();
            $number = 1;
            if ($lastTicket) {
                $lastNumber = (int) substr($lastTicket->ticket_no, -6);
                $number = $lastNumber + 1;
            }
            $model->ticket_no = $prefix . str_pad($number, 6, '0', STR_PAD_LEFT);
        });
    }
}
