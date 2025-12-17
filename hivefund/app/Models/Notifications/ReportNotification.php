<?php

namespace App\Models\Notifications;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

use App\Models\Notification;
use App\Models\Admin;
use App\Models\Report;

class ReportNotification extends Model
{
    use HasFactory;

    protected $table = 'report_notification';

    protected $primaryKey = 'id';
    public $incrementing = false;
    protected $keyType = 'int';
    public $timestamps = false;

    protected $fillable = [
        'id',
        'id_report',
    ];

    public function notification() {
        return $this->belongsTo(Notification::class, 'id', 'id');
    }

    public function report() {
        return $this->belongsTo(Report::class, 'id_report');
    }

    public function admins() {
        return $this->belongsToMany(Admin::class, 'admin_report_notification', 'id_report_notification', 'id_admin')
                    ->withPivot('is_read');
    }
}
