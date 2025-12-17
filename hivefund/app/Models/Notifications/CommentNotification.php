<?php

namespace App\Models\Notifications;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\Notification;
use App\Models\User;
use App\Models\Comment;

class CommentNotification extends Model
{
    use HasFactory;

    protected $table = 'comment_notification';
    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'id_user',
        'id_comment',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];

    public function notification() {
        return $this->belongsTo(Notification::class, 'id', 'id');
    }

    public function comment() {
        return $this->belongsTo(Comment::class, 'id_comment');
    }

    public function user() {
        return $this->belongsTo(User::class, 'id_user');
    }
}
