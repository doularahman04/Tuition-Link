<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'address',
        'email_verified',
        'phone_verified',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'last_login_at' => 'datetime',
        'email_verified' => 'boolean',
        'phone_verified' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function tutor()
    {
        return $this->hasOne(Tutor::class);
    }

    public function tuitionPosts()
    {
        return $this->hasMany(TuitionPost::class);
    }

    public function applications()
    {
        return $this->hasManyThrough(Application::class, Tutor::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'student_id');
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    public function isTutor()
    {
        return $this->role === 'tutor';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function hasTutorProfile()
    {
        return $this->tutor()->exists();
    }
}
