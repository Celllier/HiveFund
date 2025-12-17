<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Http\Controllers\FileController;

use Illuminate\Support\Facades\DB;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;


class Campaign extends Model
{
    use HasFactory;

    protected $table = 'campaign';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_org',
        'goal',
        'title',
        'description',
        'amount_raised',
        'creation_date',
        'deadline_date',
        'type',
        'status',
        'category',
        'favorites',
    ];

    protected $casts = [
        'goal' => 'decimal:2',
        'amount_raised' => 'decimal:2',
        'creation_date' => 'datetime',
        'deadline_date' => 'datetime',
    ];

    public function owner() {
        return $this->belongsTo(Account::class, 'id_user');
    }

    public function user(): BelongsTo {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function organization(): BelongsTo {
       return $this->belongsTo(Organization::class, 'id_org');
    }

    public function category(): BelongsTo {
        return $this->belongsTo(Category::class, 'category');
    }

    public function photos(): HasMany {
        return $this->hasMany(Photo::class, 'id_campaign');
    }

    public function contributions(): HasMany {
        return $this->hasMany(Contribution::class, 'id_campaign');
    }

    public function comments(): HasMany {
        return $this->hasMany(Comment::class, 'id_campaign');
    }

    public function reports(): HasMany {
        return $this->hasMany(Report::class, 'id_campaign');
    }

    public function updates(): HasMany {
        return $this->hasMany(CampaignUpdate::class, 'id_campaign');
    }

    public function favoritedByUsers(): BelongsToMany {
        return $this->belongsToMany(User::class, 'favorite_campaign', 'id_campaign', 'id_user');
    }

    public function galleryUrls() {
        return FileController::get('campaign', $this->id);
    }

    public function getFirstPhotoUrlAttribute() {
        return FileController::get('campaign', $this->id)[0];
    }
    
    public function scopeApplyFiltersAndPagination($query, $request) {
        $limit = $request->query('limit', 10);
        $offset = $request->query('offset', 0);
        $status = $request->query('status', null);
        $category_id = $request->query('category');
        $created_after = $request->query('created_after');
        $min_goal = $request->query('min_goal');
        $max_goal = $request->query('max_goal');
        $isRecent = $request->query('recent');
        $isFavorite = $request->query('favorite');

        return $query
                ->where('status', '!=', 'deleted')
                ->when($status, function ($query, $status) {   //apply status filter
                    $query->where('status', '=', $status);
                })
                ->when($category_id, function ($query, $category_id) {   //apply category filter
                    $query->where('category', '=', $category_id);
                })
                ->when($category_id, function ($query, $category_id) {   //apply category filter
                    $query->where('category', '=', $category_id);
                })
                ->when($created_after, function ($query, $created_after) {  //apply date filter
                    $query->where('creation_date', '>=', $created_after);
                })
                ->when($min_goal, function ($query, $min_goal) {  //apply min goal filter
                    $query->where('goal', '>=', $min_goal);
                })
                ->when($max_goal, function ($query, $max_goal) {  //apply min goal filter
                    $query->where('goal', '<=', $max_goal);
                })
                ->when($isFavorite, function ($query) { 
                    $query->orderBy('favorites', 'desc');
                })
                ->when($isRecent, function ($query) { 
                    $query->orderBy('creation_date', 'desc');
                })
                ->offset($offset)
                ->limit($limit);
    }

    public function deleteCompletely() {
        DB::transaction(function () {
            // Mark contributions as invalid
            if (Campaign::where('id', $this->id)->where('status', 'ongoing')->exists()) {
                $this->contributions()->update(['is_valid' => false]);
            }

            // Delete comments
            foreach($this->comments as $comment) {

                // Delete notifications linked to the comment
                DB::table('comment_notification')
                    ->where('id_comment', $comment->id)
                    ->delete();
                
                // Finally delete the comment itself
                $comment->delete();
            }

            // Delete reports
            foreach ($this->reports as $report) {

                // Delete admin review entries first
                DB::table('admin_report_notification')
                    ->whereIn('id_report_notification', function ($query) use ($report) {
                        $query->select('id')
                            ->from('report_notification')
                            ->where('id_report', $report->id);
                    })
                    ->delete();

                // Now delete notifications linked to the report
                DB::table('report_notification')
                    ->where('id_report', $report->id)
                    ->delete();

                // Finally delete the report itself
                $report->delete();
            }

            // Delete favorites
            $this->favoritedByUsers()->detach();

            // Delete photos
            FileController::delete('campaign', $this->id);

            // Delete updates and their photos
            foreach ($this->updates as $update) {

                // Delete user received entries first
                DB::table('user_campaign_update_notification')
                    ->whereIn('id_campaign_update_notification', function ($query) use ($update) {
                        $query->select('id')
                            ->from('campaign_update_notification')
                            ->where('id_campaign_update', $update->id);
                    })
                    ->delete();
                
                // Delete notifications linked to the update
                DB::table('campaign_update_notification')
                    ->where('id_campaign_update', $update->id)
                    ->delete();

                FileController::delete('campaign_update', $update->id);
                $update->delete();
            }

            // Mark campaign as deleted
            $this->update([
                'title' => 'deleted',
                'description' => 'deleted',
                'status' => 'deleted',
            ]);
        });
    }


    public function isOngoing() {
        return $this->status === 'ongoing';
    }

}
