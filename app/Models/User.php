<?php

namespace App\Models;


use App\Http\Controllers\AnalyticsTemplateController;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_active',
        'is_admin'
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
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function analyticsTemplates($page_id)
    {
        return $this->hasMany(AnalyticsTemplate::class)->where('page_id', '=', $page_id);
    }

    public function globalAnalyticsTemplates($page_id)
    {
        return AnalyticsTemplate::whereNull('user_id')->where('page_id', '=', $page_id);
    }
}
