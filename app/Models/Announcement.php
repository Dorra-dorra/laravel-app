<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;

    protected $fillable = [
        "teacher_id",
        "title",
        "content",
        "date",
        "is_important"
    ];

    protected $casts = [
        "date" => "date",
        "is_important" => "boolean"
    ];

    public function teacher()
    {
        return $this->belongsTo(User::class, "teacher_id");
    }
}
