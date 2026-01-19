<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
  protected $fillable = [
    'user_id',
    'name',
    'description',
    'cost',
    'currency',
    'billing_cycle',
    'renewal_date',
    'payment_method',
    'category_id',
    'license_key',
    'is_archived',
    'custom_properties',
  ];

  protected $casts = [
    'renewal_date' => 'date',
    'is_archived' => 'boolean',
    'cost' => 'decimal:2',
    'custom_properties' => 'array',
    'user_id' => 'integer',
  ];

  /**
   * Get the user that owns the subscription
   */
  public function user()
  {
    return $this->belongsTo(User::class);
  }

  /**
   * Encrypt license keys when storing
   */
  public function setLicenseKeyAttribute($value)
  {
    $this->attributes['license_key'] = $value ? encrypt($value) : null;
  }

  /**
   * Decrypt license keys when retrieving
   */
  public function getLicenseKeyAttribute($value)
  {
    return $value ? decrypt($value) : null;
  }

  /**
   * Get the category for this subscription
   */
  public function category()
  {
    return $this->belongsTo(Category::class);
  }

  /**
   * Get reminders sent for this subscription
   */
  public function remindersSent()
  {
    return $this->hasMany(ReminderSent::class);
  }

  /**
   * Scope to get only active (non-archived) subscriptions
   */
  public function scopeActive($query)
  {
    return $query->where('is_archived', false);
  }

  /**
   * Scope to get only archived subscriptions
   */
  public function scopeArchived($query)
  {
    return $query->where('is_archived', true);
  }

  /**
   * Get days until renewal
   */
  public function getDaysUntilRenewalAttribute()
  {
    return now()->diffInDays($this->renewal_date, false);
  }
}
