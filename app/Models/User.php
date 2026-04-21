<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Str;
use App\Models\Referral;

/**
 * User model for students, teachers, and admins.
 * 
 * Supports profile fields, referral system, course enrollments, Sanctum API tokens.
 * 
 * @package App\Models
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'avatar',
        'bio',
        'resume',
        'education',
        'college',
        'passing_year',
        'skills',
        'city',
        'state',
        'experience_level',
        'referral_code',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Boot method to auto-generate unique referral code on creation.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            $user->referral_code = self::generateReferralCode();
        });
    }

    /**
     * Generate unique referral code (KTXXXXXX format).
     * 
     * @return string Unique referral code
     */
    public static function generateReferralCode()
    {
        do {
            $code = 'KT' . strtoupper(Str::random(6));
        } while (self::where('referral_code', $code)->exists());

        return $code;
    }

    /**
     * Courses purchased by this user.
     */
    public function purchasedCourses()
    {
        return $this->belongsToMany(
            \App\Models\Course::class,
            'enrollments',
            'user_id',
            'course_id'
        )->withTimestamps();
    }

    /**
     * Referrals given by this user (as referrer).
     */
    public function referralsGiven()
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    /**
     * Referrals received by this user.
     */
    public function referralsReceived()
    {
        return $this->hasMany(Referral::class, 'referred_user_id');
    }
}
