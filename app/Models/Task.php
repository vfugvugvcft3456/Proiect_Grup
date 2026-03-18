<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $table = 'activitati';
    protected $fillable = [
        'nume',
        'descriere',
        'stare',
        'data_modificarii',
    ];
}
