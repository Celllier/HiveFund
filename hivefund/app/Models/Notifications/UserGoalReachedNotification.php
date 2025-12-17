<?php

namespace App\Models\Notifications;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class UserGoalReachedNotification extends Model
{
    use HasFactory;

    protected $table = 'user_goal_reached_notification';
    protected $primaryKey = null;
    public $incrementing = false;
    public $timestamps = false;


    protected $fillable = [
        'id_goal_notification',
        'id_user',
        'is_read'
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}