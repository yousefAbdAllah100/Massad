<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class product extends Model
{
    public function company()
    {
        return $this->belongsTo('App\company');
    }
    protected $fillable=['name','company_id','price','details','image'];
}
