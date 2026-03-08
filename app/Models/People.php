<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class People extends Model
{
    protected $fillable = ['nome', 'email'];
    public function profile()
    {
        // People possui um perfil
        return $this->hasOne(Profile::class);
    }

    public function post()
    {
        return $this->hasMany(Post::class);
    }
}
