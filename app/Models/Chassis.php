<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use \illuminate\Support\Arr;
use \App\Models\Part;

class Chassis extends Part{
    protected $table = 'chassis';

    protected $guarded = [];

    
}


