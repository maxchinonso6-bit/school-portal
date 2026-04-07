<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Semester extends Model
{
    public function courses()
{
    return $this->hasMany(Course::class);
}
    protected $fillable = ['name'];
    public $timestamps = false; // optional if you don't have created_at/updated_at
}