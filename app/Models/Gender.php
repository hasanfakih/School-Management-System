<?php
// app/Models/Gender.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Gender extends Model
{
    use HasFactory;
    protected $primaryKey = 'GenderID'; // Specify the primary key
    protected $fillable = ['GenderName'];
}
