<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // kategori ini mencakup belongstomany campaign mana saja?
    public function campaigns()
    {
        //parameter kedua adalah nama tabel pivot yang kita buat di migration
        return $this->belongsToMany(campaign::class, 'campaign_category');
    }
}
