<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aurora extends Model
{

    /**
     * The table associated with the model.
     */

    protected $table = 'aurora';

    /**
     * The attributes that are mass assignable.
     */

    protected $fillable = [
        'key',
        'value'
    ];

    /**
     * The attributes that should be hidden for serialization.
     */

    protected $hidden = [
        'id',
        'created_at',
        'updated_at',
    ];

}