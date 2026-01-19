<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'icon',
        'color',
    ];

    /**
     * Get subscriptions for this category
     */
    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
