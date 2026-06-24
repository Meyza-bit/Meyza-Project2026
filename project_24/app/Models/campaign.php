<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class campaign extends Model
{
    protected $filltable = [
        'title',
        'description',
        'collected_donation',
        'deadline'
    ];
    
    //one to one dengan campaign account
    public function account()
    {
        return $this->hasOne(CampaignAccount::class);
    }
    // relasi one to many dengan donation
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }
    // relasi many to many dengan category
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'campaign_category');
    }
}
