<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApplymentStatus extends Model
{
    public $timestamps = false;
    protected $table = 'installment_apply_status';
    protected $fillable = [
        'date',
        'society_id',
        'installment_id',
        'available_month_id',
        'installment_apply_societies_id',
        'status'
    ];

    public function casts(){
        return ['date'=>'date'];
    }
    public function applyment(){
        return $this->hasMany(Applyment::class, 'installment_apply_societies_id');
    }
}
