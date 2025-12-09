<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'FName',
        'LName',
        'Father',
        'Mother',
        'Birthdate',
        'GenderID',
        'NationalityID',
        'Phone',
        'Address'
    ];
    public $timestamps = false;     //Disable timestamps

    public function gender(){
        return $this->belongsTo(Gender::class, 'GenderID');
    }

    public function nationality(){
        return $this->belongsTo(Nationality::class, 'NationalityID');

    }
}
