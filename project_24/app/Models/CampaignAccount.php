<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignAccount extends Model
{
    //mass assignment
    protected $fillable = [
        'account_number',
        'bank_name',
        'account_name',
        'campaign_id'
    ];
    // relasi one to one dengan campaign
    public function campaign()
    {
        return $this->belongsTo(campaign::class);   
    }
}