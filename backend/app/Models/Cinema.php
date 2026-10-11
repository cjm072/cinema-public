<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Cinema extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'name',
        'postcode',
        'city',
        'state',
        'street',
    ];

    /**
     * A cinema has many halls
     */
    public function halls()
    {
        return $this->hasMany(Hall::class);
    }

}
