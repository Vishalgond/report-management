<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequestTeam extends Model
{
    use SoftDeletes;
    
    protected $fillable = ['request_id', 'user_id'];

}
