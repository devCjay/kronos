<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'image',
        'status',
        'cms_permissions',
        'lang',
        'theme_preference',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'cms_permissions' => 'array',
        ];
    }

    public function canCms(string $capability): bool
    {
        if (! in_array($this->status, [1, '1', true, 'active'], true)) return false;
        return $this->cms_permissions === null || in_array($capability, $this->cms_permissions, true);
    }

    public function cmsAuditLogs() { return $this->hasMany(CmsAuditLog::class); }

    /**
     * Get the admin's name.
     */
    public function getNameAttribute()
    {
        if (config('app.env') === 'sandbox' && session()->has('sandbox_user')) {
            return session()->get('sandbox_user')->name;
        }
        return $this->attributes['name'];
    }

    /**
     * Get the admin's email.
     */
    public function getEmailAttribute()
    {
        if (config('app.env') === 'sandbox' && session()->has('sandbox_user')) {
            return session()->get('sandbox_user')->email;
        }
        return $this->attributes['email'];
    }
}
