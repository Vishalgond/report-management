<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\CommentTypeEnum;
use App\Enums\UserEnum;
use App\Http\Resources\UserApiResource;
use Jeffgreco13\FilamentBreezy\Traits\TwoFactorAuthenticatable;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Filament\Models\Contracts\FilamentUser;
use Illuminate\Notifications\Notifiable;
use Filament\Models\Contracts\HasAvatar;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;
use Filament\Panel;
use Laravel\Sanctum\HasApiTokens;
use App\Traits\ModelTraits\HasMeta;
use App\Traits\ModelTraits\HasQueryHelper;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;


class User extends Authenticatable implements HasAvatar, FilamentUser, MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable, HasRoles, HasApiTokens, HasMeta, HasQueryHelper, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar_url',
        'email_verified_at',
        'is_admin',
        'status',
    ];
    protected $appends = ['full_address', 'profile_url'];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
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
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'status' => UserEnum::class,
            'meta_data' => 'array',
        ];
    }

    public function canAccessPanel(Panel $panel): bool 
    {
        return $this->is_admin;
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->avatar_url ? Storage::url($this->avatar_url) : null ;
    }

    public function isAdmin()
    {
        return $this->is_admin;
    }
    public function employee(): HasOne
    {
        return $this->hasOne(Employee::class);
    }

    public function getFullAddressAttribute()
    {
        return $this->getMeta('address') ? ( $this->getMeta('address') . ', ' . $this->getMeta('city_name') . ', ' . $this->getMeta('state_name') . ', ' . $this->getMeta('country_name') ) : '';
    }

    public function getProfileUrlAttribute()
    {
        return asset('storage/' . $this->avatar_url);
    }
}
