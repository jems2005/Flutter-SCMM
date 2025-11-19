<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'event_date', 'club_id'];
    public function club()
    {
        return $this->belongsTo(Club::class);
    }
}
