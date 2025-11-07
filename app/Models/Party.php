<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    protected $table = 'parties';

    protected $fillable = [
        'party_type',
        'full_name',
        'phone_no',
        'address',
        'email',
        'account_holder_name',
        'bank_name',
        'account_number',
        'ifsc_code',    
        'branch_address',
    ];

    public function bills()
    {
        return $this->hasMany(Bill::class);
    }
}
