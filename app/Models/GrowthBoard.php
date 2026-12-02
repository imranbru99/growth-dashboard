<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GrowthBoard extends Model
{
    protected $table = 'growth_boards';

    protected $fillable = ['month', 'gained', 'lost', 'reason'];

    protected $casts = [];
}
