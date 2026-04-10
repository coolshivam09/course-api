<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Role extends Model

{

    use HasFactory;
        protected $fillable = ['name'];


    public function role()
{
    return $this->belongsTo(Role::class);
}

public function courses()
{
    return $this->hasMany(Course::class, 'instructor_id');
}

public function enrollments()
{
    return $this->hasMany(Enrollment::class);
}

}
