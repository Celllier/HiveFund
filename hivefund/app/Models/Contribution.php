<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class Contribution extends Model
{
    use HasFactory;

    protected $table = 'contribution';
    
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'id_campaign',
        'id_org',
        'value',
        'transaction_date',
        'payment_method',
        'is_valid'
    ];

    protected $casts= [
        'transaction_date' => 'datetime',
    ];

    public function campaign(): BelongsTo {
        return $this->belongsTo(Campaign::class, 'id_campaign');
    }

    public function donor() {
        return $this->belongsTo(Account::class, 'id_user');
    }

    public function organization(): BelongsTo {
        return $this->belongsTo(Organization::class, 'id_org');
    }
    public function user(){
        return $this->belongsTo(User::class, 'id_user');
    }
}
