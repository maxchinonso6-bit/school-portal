<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Level extends Model
{
    protected $fillable = ['name'];
    public $timestamps = false; // optional if you don't have created_at/updated_at
}