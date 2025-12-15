<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    // app/Models/User.php

    protected $fillable = [
        'name',
        'student_id', // PASTIKAN INI ADA jika Anda menggunakan kolom ini
        'email',
        'password',
        'role', // Jika Anda menetapkan role default
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
    // ...
}