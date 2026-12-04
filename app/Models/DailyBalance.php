<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyBalance extends Model
{
    protected $fillable = [
        'date',
        'opening_balance',
        'cash_sales',
        'cash_refunds',
        'cash_exchange_in',
        'expected_balance',
        'closing_balance',
        'is_open',
        'is_closed',
        'opened_at',
        'opened_by',
        'opened_authorized_by',
        'closed_at',
        'closed_by',
        'closed_authorized_by',
        'closing_notes',
    ];

    protected $casts = [
        'opening_balance' => 'decimal:2',
        'cash_sales' => 'decimal:2',
        'cash_refunds' => 'decimal:2',
        'cash_exchange_in' => 'decimal:2',
        'expected_balance' => 'decimal:2',
        'closing_balance' => 'decimal:2',
        'is_open' => 'boolean',
        'is_closed' => 'boolean',
    ];

    public function openedByUser()
    {
        return $this->belongsTo(User::class, 'opened_by');
    }

    public function openedAuthorizedByUser()
    {
        return $this->belongsTo(User::class, 'opened_authorized_by');
    }

    public function closedByUser()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function closedAuthorizedByUser()
    {
        return $this->belongsTo(User::class, 'closed_authorized_by');
    }
}
