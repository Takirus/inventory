<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    use HasFactory;

    protected $fillable = [
        'object_id',
        'name',
    ];

    public function object()
    {
        return $this->belongsTo(LocationObject::class);
    }

    public function equipments()
    {
        return $this->hasMany(Equipment::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }

}
