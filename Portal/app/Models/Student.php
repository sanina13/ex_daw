<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'number' , 'email', 'program_id'];

    public function program()           
    {
        return $this->belongsTo(Program::class);
    }

    public function grades()       
    {
        return $this->hasMany(Grade::class);
    }
}
