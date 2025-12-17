<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $table = 'category';
    
    public $timestamps = false;

    protected $fillable = [
        'name',
    ];

    public function campaigns(): HasMany {
        return $this->hasMany(Campaign::class, 'category');
    }
}