<?php

namespace App\Models\Notifications;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class AdminReportNotification extends Model
{
    use HasFactory;

    protected $table = 'admin_report_notification';
    protected $primaryKey = null;
    public $timestamps = false;
    public $incrementing = false;

    protected $fillable = [
        'id_report_notification',
        'id_admin',
        'is_read',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}

