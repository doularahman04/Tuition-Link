<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function tutors()
    {
        return $this->belongsToMany(Tutor::class, 'tutor_subject')
                    ->withPivot('hourly_rate', 'experience_description')
                    ->withTimestamps();
    }

    public function tuitionPosts()
    {
        return $this->hasMany(TuitionPost::class);
    }
}
