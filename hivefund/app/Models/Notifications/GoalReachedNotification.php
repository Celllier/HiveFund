<?php

namespace App\Models\Notifications;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\Notification;
use App\Models\User;
use App\Models\Campaign;

class GoalReachedNotification extends Model
{
    use HasFactory;

    protected $table = 'goal_reached_notification';
    
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'id_campaign',
    ];

    public function notification() {
        return $this->belongsTo(Notification::class, 'id', 'id');
    }

    public function campaign() {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

    public function users() {
        return $this->belongsToMany(User::class, 'user_goal_reached_notification', 'id_goal_notification', 'id_user')
                    ->withPivot('is_read');
    }
}

