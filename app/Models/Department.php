<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    protected $table = 'departmen';
    protected $guarded = [];

    public function career(){
        return $this->hasMany(Career::class, 'id_departmen', 'id');
    }

    public function Cv(){
        return $this->hasMany(ApplyCv::class, 'id_department', 'id');
    }
}
