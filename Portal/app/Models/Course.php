<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name', 'program_id'];

    public function program()           
    {
        return $this->belongsTo(Program::class);
    }

    public function grades()       
    {
        return $this->hasMany(Grade::class);
    }
}
