<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    use HasFactory;

    protected $table = 'comment';
    
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_campaign',
        'message',
        'creation_date',
        'is_deleted',
    ];

    protected $casts = [
        'creation_date' => 'datetime',
    ];

    public function campaign(): BelongsTo {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'id_user');
    }
}