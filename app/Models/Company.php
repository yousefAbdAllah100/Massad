<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
   public function products()
{
    return $this->hasMany('App\Models\Product');
}
public function user()
{
    return $this->belongsTo('App\Models\User');
}
protected $fillable=['name','profile_image','user_id'];
}
