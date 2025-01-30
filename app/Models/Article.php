<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Article extends Model
{
    protected $table = 'article';
    protected $primaryKey = 'article_id';
    protected $guarded = [];

    public function Users(){
        return $this->belongsTo(User::class,'created_by', 'id');
    }
}
