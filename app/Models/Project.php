<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    public function user(){
        return $this->belongsTo(User::class);
    }
    protected $fillable=[
        'title', 
        'description', 
        'link', 
        'thumbnail', 
        'user_id'
    ];
}
