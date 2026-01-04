<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_name',
        'designation',
        'start_date',
        'end_date',
        'details',
        'status',
    ];
}
