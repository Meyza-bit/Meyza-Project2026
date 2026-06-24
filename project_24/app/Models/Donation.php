<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'campaign_id',
        'amount',
        'donor_name',
        'message'
    ];
    // donasi ini dikirim untuk (belongsTo)campaign mana?
    public function campaign()
    {
        return $this->belongsTo(campaign::class);
    }
}
