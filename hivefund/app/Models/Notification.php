<?php

namespace App\Models;

use App\Models\Notifications\CommentNotification;
use App\Models\Notifications\ContributionNotification;
use App\Models\Notifications\GoalReachedNotification;
use App\Models\Notifications\FavoriteNewNotification;
use App\Models\Notifications\CampaignUpdateNotification;
use App\Models\Notifications\VerificationNotification;
use App\Models\Notifications\ReportNotification;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasOne;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notification';
    
    public $timestamps = false;

    protected $fillable = [
        'title',
        'message',
        'sent_date'
    ];

    protected $casts = [
        'sent_date' => 'date',
    ];

    // New reports send notifications to admins
    public function reportNotification() {
        return $this->hasOne(ReportNotification::class, 'id', 'id');
    }

    // New comments send notifications to owners
    public function commentNotification() {
        return $this->hasOne(CommentNotification::class, 'id', 'id');
    }

    // New contributions send notifications to owners
    public function contributionNotification() {
        return $this->hasOne(ContributionNotification::class, 'id', 'id');
    }

    // Reaching campaign goal sends notifications to owner
    public function goalReachedNotification() {
        return $this->hasOne(GoalReachedNotification::class, 'id', 'id');
    }

    // New campaigns associated with favorite organization send notifications to users who favorited the organization
    public function favoriteNewNotification() {
        return $this->hasOne(FavoriteNewNotification::class, 'id', 'id');
    }

    // New updates on campaigns send notifications to funders of that campaign
    public function campaignUpdateNotification() {
        return $this->hasOne(CampaignUpdateNotification::class, 'id', 'id');
    }

    // Getting organization verified by admin, sends notification to organization
    public function verificationNotification() {
        return $this->hasOne(VerificationNotification::class, 'id', 'id');
    }
}