<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplyCv extends Model
{
    protected $table = 'cv_apply';
    protected $primaryKey = 'cv_id';
    protected $guarded = [];

    public function department(){
        return $this->belongsTo(Department::class, 'id_department', 'id');
    }
    public function position(){
        return $this->belongsTo(Position::class, 'id_position'. 'id');
    }

    public function career(){
        return $this->belongsTo(Career::class, 'id_career', 'id');
    }
}
