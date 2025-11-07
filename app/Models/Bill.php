<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bill extends Model
{
    protected $table = 'gst_bills';

    public function party()
    {
        return $this->belongsTo(Party::class);
    }


    protected $fillable = [
        'party_id',
        'invoice_date',
        'invoice_number',
        'item_description',
        'total_amount',
        'igst_rate',
        'igst_amount',
        'cgst_rate',
        'cgst_amount',
        'sgst_rate',
        'sgst_amount',
        'final_total_amount',
        'net_amount',
        'tax_amount',
        'declaration',
    ];
}
