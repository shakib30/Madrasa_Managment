<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvoiceItem extends Model
{
    use \App\Traits\Auditable;

    use HasFactory;
    protected $guarded = ['id'];

    public function feeCategory()
    {
        return $this->belongsTo(FeeCategory::class);
    }

    public function invoice()
    {
        return $this->belongsTo(Invoice::class);
    }




}