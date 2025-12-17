<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\Notifications\ReportNotification;

class Admin extends Model
{
    protected $table = 'admin';
    protected $primaryKey = 'id';

    public function account() {
        return $this->belongsTo(Account::class, 'id');
    }

    public function campaignUpdateNotifications(): HasMany {
        return $this->hasMany(AdminReportNotification::class, 'id_admin', 'id');
    }

    public function allNotifications() {
        $adminId = $this->id;

        $reportIds = ReportNotification::whereHas('admins', function($q) use ($adminId) {
            $q->where('admin.id', $adminId);
        })->pluck('id');

        return Notification::whereIn('id', $reportIds)->with('reportNotification.admins',)->orderByDesc('sent_date')->get();
    }
}
