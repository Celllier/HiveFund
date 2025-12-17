<?php

namespace App\Models\Notifications;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserCampaignUpdateNotification extends Model
{
    use HasFactory;

    protected $table = 'user_campaign_update_notification';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'id_campaign_update_notification',
        'id_user',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
