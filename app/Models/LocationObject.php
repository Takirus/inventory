<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationObject extends Model
{
    use HasFactory;

    protected $table = 'objects';

    protected $fillable = [
        'address',
    ];

    public function location()
    {
        return $this->hasMany(Location::class);
    }

}
