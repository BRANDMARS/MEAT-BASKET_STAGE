<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * A shop location (Admin → Store Contact Details). Customers pick one at checkout.
 */
class Store extends Model
{
    protected $table = 'stores';

    protected $fillable = ['name', 'address_line1', 'address_line2', 'city', 'state', 'zip', 'phone', 'email', 'hours', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    /** "7979 N MacArthur Blvd, Irving, TX 75063" */
    public function getFullAddressAttribute(): string
    {
        return collect([$this->address_line1, $this->address_line2])->filter()->join(', ')
            . ', ' . $this->city . ', ' . $this->state . ' ' . $this->zip;
    }

    /** "4699969396" for tel: links */
    public function getPhoneDigitsAttribute(): string
    {
        return preg_replace('/[^0-9+]/', '', (string) $this->phone);
    }

    public function orders()
    {
        return $this->hasMany(orders::class, 'store_id');
    }
}
