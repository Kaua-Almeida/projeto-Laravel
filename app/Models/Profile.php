<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'apresentation'
    ];
    public function People()
    {
        //Profile pertence a usuário
        return $this->belongsTo(User::class);
    }
}
