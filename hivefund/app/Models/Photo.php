<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Photo extends Model
{
    use HasFactory;

    protected $table = 'photo';
    
    public $timestamps = false;

    protected $fillable = [
        'id_campaign',
        'id_campaign_update',
        'path',
    ];

    public function getUrlAttribute() {
        if (preg_match('/^https?:\/\//', $this->path)) {
            return $this->path; // already a full URL
        }
        return asset($this->path);
    }

    public function campaign(): BelongsTo {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

    public function campaignUpdate(): BelongsTo {
        return $this->belongsTo(CampaignUpdate::class, 'id_campaign_update');
    }
}
