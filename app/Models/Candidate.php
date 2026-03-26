<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    protected $table = 'candidates';
    protected $fillable = ['First_name', 'Middle_name', 'Last_name', 'Gender', 'Address', 'Position', 'Party_list'];
}
