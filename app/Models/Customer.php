<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['guest_code', 'name', 'phone'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Generate the next guest code (Guest_0000001, Guest_0000002, ...)
     */
    public static function generateGuestCode(): string
    {
        $last = static::orderByDesc('id')->first();
        $nextNumber = $last ? ($last->id + 1) : 1;
        return 'Guest_' . str_pad($nextNumber, 7, '0', STR_PAD_LEFT);
    }
}