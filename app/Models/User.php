<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;
    public $timestamps = false;

    protected $fillable = ['name', 'email', 'password', 'is_admin'];

    // Define a One-to-many relationship with the Company model
    // In other words, one user can have many companies
    public function company() {
        return $this->hasMany(Company::class);
    }
}
