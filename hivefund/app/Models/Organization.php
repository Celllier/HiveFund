<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;


class Organization extends Model
{
    protected $table = 'organization';
    protected $primaryKey = 'id';
    public $timestamps = false;

    //fill more
    protected $fillable = [
        'id',
        'registration_number',
        'contact_email',
        'address',
        'established_year',
        'is_verified',
        'verified_year',
        'favorites',
    ];
    
    public function account(): BelongsTo{
        return $this->belongsTo(Account::class, 'id', 'id');
    }

    public function campaigns() {
        return $this->hasMany(Campaign::class, 'id_org', 'id');
    }

    public function contributions() {
        return $this->hasMany(Contribution::class, 'id_org', 'id');
    }

    public function favoritedByUsers(): BelongsToMany {
        return $this->belongsToMany(User::class, 'favorite_organization', 'id_org', 'id_user');
    }

    public function verificationNotification(): HasOne {
        return $this->hasOne(VerificationNotification::class, 'id_org', 'id');
    }

    public function allNotifications() {
        $notification = Notification::whereHas('verificationNotification', function ($q) {
                $q->where('id_org', $this->id);
            })
            ->with('verificationNotification')
            ->first();

        return $notification 
            ? collect([$notification]) 
            : collect();
    }


    public function scopeApplyOrderAndPagination($query, $request) {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 0);
        $isRecent = $request->query('recent');
        $isFavorite = $request->query('favorite');

        return $query
                ->join('account', 'account.id', '=', 'organization.id')
                ->when($isFavorite, function ($query) { 
                    $query->orderBy('favorites', 'desc');
                })
                ->when($isRecent, function ($query) { 
                    $query->orderBy('account.creation_date', 'desc');
                })
                ->where('account.status', 'active')
                ->offset($offset)
                ->limit($limit)
                ->select('organization.*');
    }
}
