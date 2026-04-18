<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable, HasRoles;

    public $timestamps = false; // Add this line

    protected $table = 'users';

    protected $fillable = [
        'id',
        'username',
        'email',
        'password',
        'email_otp',
        'phone',
        'phone_otp',
        'device_id',
        'pin',
        'email_verified',
        'phone_verified',
        'full_name',
        'birth_date',
        'image_url',
        'pin_status',
        'fcm_token',
        'deleted',
        'created_at',
        'updated_at',
        'password_updated_at',
        'apple_id',
        'biometric_status',
        'face_id_status',
        'social_login_status',
        'google_id',
        'google_token',
        'google_access_token',
        'google_refresh_token',
        'google_token_expires_at',
        'gsc_access_token',
        'gsc_refresh_token',
        'gsc_connected',
        'gsc_token_expires_at',
        'psychometric_completed',
        'last_step'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'id' => 'integer',
        'email_otp' => 'integer',
        'phone_otp' => 'integer',
        'email_verified' => 'integer',
        'phone_verified' => 'integer',
        'pin_status' => 'integer',
        'biometric_status' => 'integer',
        'face_id_status' => 'integer',
        'social_login_status' => 'integer',
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'gsc_token_expires_at' => 'datetime',
        'gsc_connected' => 'boolean',
        'psychometric_completed' => 'boolean',
        'last_step' => 'integer',
    ];

    protected $dates = [
        'deleted',
        'created_at',
        'updated_at',
        'password_updated_at',
    ];

    public function contentGeniusArticles()
    {
        return $this->hasMany(ContentGeniusArticle::class);
    }
    // JWT Required Methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // Get all permissions for the user
    public function getAllPermissions()
    {
        $permissions = $this->permissions;
        if ($this->roles) {
            $permissions = $permissions->merge($this->getPermissionsViaRoles());
        }
        return $permissions->sort()->values();
    }

    // Get direct permissions
    public function getDirectPermissions()
    {
        return $this->permissions;
    }

    // Get permissions via roles
    public function getPermissionsViaRoles()
    {
        return $this->roles->flatMap(function ($role) {
            return $role->permissions;
        })->sort()->values();
    }

    // Relationships
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    public function primaryBusiness()
    {
        return $this->hasOne(PrimaryBusiness::class);
    }

    public function secondaryBusinesses()
    {
        return $this->hasMany(SecondaryBusiness::class);
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role');
    }

    public function userSubscriptions()
    {
        return $this->hasMany(UserSubscription::class);
    }

    public function quickbooksAccounts()
    {
        return $this->hasMany(QuickbooksAccount::class);
    }

    public function quickbooksCustomers()
    {
        return $this->hasMany(QuickbooksCustomer::class);
    }

    public function quickbooksInvoices()
    {
        return $this->hasMany(QuickbooksInvoice::class);
    }

    public function quickbooksTokens()
    {
        return $this->hasMany(QuickbooksToken::class);
    }

    public function quickbooksBalanceSheetReports()
    {
        return $this->hasMany(QuickBooksBalanceSheetReportHeader::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function calendarEvents()
    {
        return $this->hasMany(CalendarEvent::class);
    }

    public function imageRecords()
    {
        return $this->hasMany(ImageRecord::class);
    }

    public function videoRecords()
    {
        return $this->hasMany(VideoRecord::class);
    }

    public function socials()
    {
        return $this->hasMany(Social::class);
    }

    public function tokens()
    {
        return $this->hasMany(Token::class);
    }

    public function userFeedback()
    {
        return $this->hasMany(UserFeedback::class);
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function siteEvents()
    {
        return $this->hasMany(SiteEvent::class);
    }
    public function feedback()
    {
        return $this->hasMany(SeoFeedback::class);
    }
}
