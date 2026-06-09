<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuCategory extends Model
{
    protected $fillable = ['vendor_id', 'name'];

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }
}