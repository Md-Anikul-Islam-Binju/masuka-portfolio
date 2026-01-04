<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Education extends Model
{
    use HasFactory;

    protected $fillable = [
        'institute_name',
        'degree_name',
        'department',
        'result',
        'passing_year',
        'status',
    ];

    
}
