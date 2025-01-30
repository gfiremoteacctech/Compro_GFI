<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    protected $table = 'career';
    protected $primaryKey = 'career_id';
    protected $guarded = [];

    public function department(){
        return $this->belongsTo(Department::class, 'id_departement', 'id');
    }

    public function position (){
        return $this->belongsTo(Position::class, 'id_position', 'id');
    }

    public function Cv(){
        return $this->hasMany(ApplyCv::class, 'id_career', 'id');
    }
}
