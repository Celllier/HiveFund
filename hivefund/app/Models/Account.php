<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Http\Controllers\FileController;

// Import Eloquent relationship classes.
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'account';

    // Disable default created_at and updated_at timestamps for this model.
    public $timestamps  = false;

    /**
     * The attributes that are mass assignable.
     *
     * Only these fields may be filled using methods like create() or update().
     * This protects against mass-assignment vulnerabilities.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'description',
        'profile_picture_path',
        'creation_date',
        'status',
        'google_id',
    ];
    

    /**
     * The attributes that should be hidden when serializing the model
     * (e.g., to arrays or JSON).
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * The attributes that should be cast to a specific type.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
    #        'email_verified_at' => 'datetime',
            // Ensures password is always hashed automatically when set.
            'password' => 'hashed',
            'creation_date' => 'datetime' 
        ];
    }



    public function user() {
        return $this->hasOne(User::class, 'id');
    }

    public function isUser() {
        return $this->user()->exists();
    }

    public function organization() {
        return $this->hasOne(Organization::class, 'id');
    }

    public function isOrganization() {
        return $this->organization()->exists();
    }


    public function admin() {
        return $this->hasOne(Admin::class, 'id');
    }

    public function isAdmin() {
        return $this->admin()->exists();
    }

    public function getProfilePictureUrlAttribute() {
        return FileController::get('profile', $this->id)[0];
    }

    public function isActive() {
        return $this->status === 'active';
    }
}
