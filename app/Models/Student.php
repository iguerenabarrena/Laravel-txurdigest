<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;
    protected $fillable = ['name', 'email', 'birth_date' , 'city'];

    public function modules()
    {
        return $this->belongsToMany(Module::class)->withPivot('grade');
    }
}
