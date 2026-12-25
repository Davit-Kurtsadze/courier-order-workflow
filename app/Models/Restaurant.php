<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Restaurant extends Model
{
    protected $fillable = ['name', 'address', 'certificate_path'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
