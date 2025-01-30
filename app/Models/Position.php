<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Position extends Model
{
    use HasFactory;
    protected $table = 'position';
    protected $guarded = [];

    public function career(){
        return $this->hasMany(Career::class, 'id_position', 'id');
    }

    public function Cv(){
        return $this->hasMany(ApplyCv::class, 'id_position', 'id');
    }
}
