<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'body',
        'image_url',
        'target_type',
        'target_value',
        'click_action',
        'action_buttons',
        'data_payload',
        'status',
        'sent_count',
        'failed_count',
        'read_count',
        'created_by',
        'sent_at',
        'scheduled_at',
        'started_at',
    ];

    protected $casts = [
        'action_buttons' => 'array',
        'data_payload' => 'array',
        'sent_at' => 'datetime',
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
    ];

    public function logs()
    {
        return $this->hasMany(NotificationLog::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
