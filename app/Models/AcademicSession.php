<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicSession extends Model
{
    protected $fillable = ['name', 'is_active'];

    public function semesters()
    {
        return $this->hasMany(Semester::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    protected static function booted()
    {
        static::creating(function ($academicSession) {
            if ($academicSession->is_active) {
                self::where('is_active', true)->update(['is_active' => false]);
            }
        });

        static::created(function ($academicSession) {
            $academicSession->semesters()->createMany([
                ['name' => 'first'],
                ['name' => 'second'],
            ]);
        });
    }
}