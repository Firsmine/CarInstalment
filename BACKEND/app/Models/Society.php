<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Society extends Authenticatable
{
    use HasFactory, Notifiable;
    use HasApiTokens;

    protected $fillable = [
        'id_card_number',
        'password',
        'name',
        'born_date',
        'gender',
        'address',
        'regional_id'
    ];

    public function regional(){
        return $this->belongsTo(Regional::class, 'regional_id');
    }
    public function validation(){
        return $this->hasMany(Validation::class, 'society_id');
    }
    public function applyment(){
        return $this->belongsTo(Applyment::class, 'society_id');
    }
    public function applymentStatus(){
        return $this->belongsTo(ApplymentStatus::class, 'society_id');
    }
}
