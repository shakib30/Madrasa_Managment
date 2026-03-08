<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = [
        'donor_name',
        'donor_phone',
        'donor_email',
        'donor_address',
        'category',
        'payment_method',
        'rejection_note',
        'payment_number',
        'transaction_id',
        'amount',
        'date',
        'receipt_no',
        'status',
        'note'
    ];
    protected $casts = ['date' => 'date', 'amount' => 'decimal:2'];
}
