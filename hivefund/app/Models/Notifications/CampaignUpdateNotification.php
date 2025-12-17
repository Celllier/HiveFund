<?php

namespace App\Models\Notifications;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\Notification;
use App\Models\User;
use App\Models\CampaignUpdate;

class CampaignUpdateNotification extends Model
{
    use HasFactory;

    protected $table = 'campaign_update_notification';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'id',
        'id_campaign_update',
    ];

    public function notification() {
        return $this->belongsTo(Notification::class, 'id', 'id');
    }

    public function campaign_update() {
        return $this->belongsTo(CampaignUpdate::class, 'id_campaign_update');
    }

    public function users() {
        return $this->belongsToMany(User::class, 'user_campaign_update_notification', 'id_campaign_update_notification', 'id_user')
                    ->withPivot('is_read');
    }
}
