<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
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
        "role_id",
        "class_id",
        "phone",
        "birth_date",
        "address",
        'name',
        'email',
        'password',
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
        "birth_date" => "date",
        'email_verified_at' => 'datetime',
    ];

    // Relations
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, "class_id");
    }

    public function grades()
    {
        return $this->hasMany(Grade::class, "student_id");
    }

    public function absences()
    {
        return $this->belongsToMany(Absence::class, "student_id");
    }

    public function announcements()
    {
        return $this->hasMany(Announcement::class, "teacher_id");
    }

    public function sentMessages()
    {
        return $this->hasMany(Message::class, "sender_id");
    }

    public function receivedMessages()
    {
        return $this->hasMany(Message::class, "receiver_id");
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, "teacher_id");
    }

    // Helper methods
    public function isStudent()
    {
        return $this->role->name === "student";
    }

    public function isTeacher()
    {
        return $this->role->name === "teacher";
    }

    public function isAdmin()
    {
        return $this->role->name === "admin";
    }
}
