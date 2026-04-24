<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $fillable = [
        'title',
        'short_description',
        'full_description',
        'image',
        'category_id',
        'auther_id'
    ];

    public function auther(){
        return $this->belongsTo(Auther::class);
    }

    public function category(){
        return $this->belongsTo(Category::class);
    }
}
