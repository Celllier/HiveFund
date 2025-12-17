<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Http\Controllers\FileController;

class CampaignUpdate extends Model
{
    use HasFactory;

    protected $table = 'campaign_update';
    
    public $timestamps = false;

    protected $fillable = [
        'id_campaign',
        'title',
        'message',
        'update_date',
    ];

    protected $casts = [
        'update_date' => 'datetime',
    ];

    public function campaign(): BelongsTo {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

    public function photos(): HasMany {
        return $this->hasMany(Photo::class, 'id_campaign_update');
    }

    public function galleryUrls() {
        return FileController::get('campaign_update', $this->id);
    }
}