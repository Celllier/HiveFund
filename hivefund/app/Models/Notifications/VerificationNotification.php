<?php

namespace App\Models\Notifications;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\Notification;
use App\Models\Organization;

class VerificationNotification extends Model
{
    use HasFactory;

    protected $table = 'verification_notification';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'id_org',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function notification() {
        return $this->belongsTo(Notification::class, 'id', 'id');
    }

    public function organization() {
        return $this->belongsTo(Organization::class, 'id_org');
    }
}