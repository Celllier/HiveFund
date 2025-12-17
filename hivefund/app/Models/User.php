<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Model;


use App\Models\Notifications\GoalReachedNotification;
use App\Models\Notifications\FavoriteNewNotification;
use App\Models\Notifications\CampaignUpdateNotification;
use App\Http\Controllers\FileController;

use App\Models\Campaign;


class User extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'date_of_birth',
    ];


    protected function casts(): array{
        return [
            'date_of_birth' => 'datetime',
        ];
    }

    public function account(): BelongsTo{
        return $this->belongsTo(Account::class, 'id', 'id');
    }

    public function campaigns(): HasMany{
        return $this->hasMany(Campaign::class, 'id_user', 'id');
    }

    public function favoriteCampaigns(): BelongsToMany {
        return $this->belongsToMany(Campaign::class, 'favorite_campaign', 'id_user', 'id_campaign');
    }

    public function favoriteOrganizations(): BelongsToMany {
        return $this->belongsToMany(Organization::class, 'favorite_organization', 'id_user', 'id_org');
    }

    public function commentNotifications(): HasMany {
        return $this->hasMany(CommentNotification::class, 'id_user', 'id');
    }

    public function contributionNotifications(): HasMany {
        return $this->hasMany(ContributionNotification::class, 'id_user', 'id');
    }

    public function goalReachedNotifications() {
        return $this->belongsToMany(GoalReachedNotification::class, 'user_goal_reached_notification', 'id_user', 'id_goal_notification')
                    ->withPivot('is_read');
    }

    public function favoriteNewNotifications() {
        return $this->belongsToMany(FavoriteNewNotification::class, 'user_favorite_new_notification', 'id_user', 'id_favorite_notification')
                    ->withPivot('is_read');
    }

    public function campaignUpdateNotifications() {
        return $this->belongsToMany(CampaignUpdateNotification::class, 'user_campaign_update_notification', 'id_user', 'id_campaign_update_notification')
                    ->withPivot('is_read');
    }

    public function allNotifications()
    {
        $userId = $this->id;

        // Get IDs for pivot-based notifications that belong to this user and are unread
        $goalIds = GoalReachedNotification::whereHas('users', function($q) use ($userId) {
            $q->where('users.id', $userId);
        })->pluck('id');

        $favoriteIds = FavoriteNewNotification::whereHas('users', function($q) use ($userId) {
            $q->where('users.id', $userId);
        })->pluck('id');

        $campaignUpdateIds = CampaignUpdateNotification::whereHas('users', function($q) use ($userId) {
            $q->where('users.id', $userId);
        })->pluck('id');

        // Query the main notifications table
        return Notification::whereHas('commentNotification', fn($q) => $q->where('id_user', $userId))
            ->orWhereHas('contributionNotification', fn($q) => $q->where('id_user', $userId))
            ->orWhereIn('id', $goalIds)
            ->orWhereIn('id', $favoriteIds)
            ->orWhereIn('id', $campaignUpdateIds)
            ->with([
                'commentNotification',
                'contributionNotification',
                'goalReachedNotification.users',
                'favoriteNewNotification.users',
                'campaignUpdateNotification.users',
            ])
            ->orderByDesc('sent_date')
            ->get();
    }

   

}
