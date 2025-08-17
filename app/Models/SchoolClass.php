<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;

    protected $table = 'classes';
    protected $fillable = ["name", "level", "description"];

    public function users()
    {
        return $this->hasMany(User::class, "class_id");
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, "class_id");
    }
}
