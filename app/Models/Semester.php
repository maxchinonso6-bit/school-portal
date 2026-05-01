<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
protected $fillable = ['session_id', 'name'];

public function session()
    {
        return $this->belongsTo(Session::class);
    } 
public function courses()
{
    return $this->hasMany(Course::class);
}
    public $timestamps = false; // optional if you don't have created_at/updated_at
}