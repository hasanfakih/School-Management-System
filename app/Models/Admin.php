<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class Admin extends Authenticatable {
   use HasFactory, Notifiable;

   protected $table = 'admin';
   protected $primaryKey = 'adminID';

   protected $fillable = [
       'fname',
       'lname',
       'email',
       'password',
   ];

   protected $hidden = [
      'password',
      'remember_token',
  ];
}