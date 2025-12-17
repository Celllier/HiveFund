<?php

namespace App\Models\Notifications;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\Notification;
use App\Models\User;
use App\Models\Contribution;

class ContributionNotification extends Model
{
    use HasFactory;

    protected $table = 'contribution_notification';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'id_user',
        'id_contribution',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function notification() {
        return $this->belongsTo(Notification::class, 'id', 'id');
    }

    public function contribution() {
        return $this->belongsTo(Contribution::class, 'id_contribution');
    }

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }
}
