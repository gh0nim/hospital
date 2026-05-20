<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Appointment extends Model
{
    use HasFactory;
    use Translatable,HasRoles;
    protected $fillable = ['name', 'locale', 'doctor_id'];
    protected $translatedAttributes = ['name'];
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
