<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Patient extends Model {
    use HasFactory;
    protected $fillable = [
        'hospital_id',
        'name',
        'address',
        'phone'
    ];
    public function hospital(){ return $this->belongsTo(Hospital::class); }
}