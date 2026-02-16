<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Basin extends Model
{
    protected $table = 'basins';
    protected $primaryKey = 'basin_id';
    public $timestamps = false;

    protected $fillable = [
        'basin_name',
        'basin_state',
        'is_deleted',
    ];
}
