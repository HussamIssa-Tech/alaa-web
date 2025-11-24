<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quizs extends Model
{
    protected $table = 'Quizs'; 
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $fillable = ['Number', 'Image', 'Name'];
}
