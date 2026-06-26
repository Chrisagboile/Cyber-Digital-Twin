<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Organisation extends Model
{
    protected $fillable = [
        'name',
        'sector',
        'size',
        'country'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }
}