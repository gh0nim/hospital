<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Permission\Traits\HasRoles;

class Doctor extends Model
{
    use HasFactory,HasRoles;
    use Translatable;
    public $fillable = ['id','email', 'email_verified_at', 'password', 'phone', 'name', 'section_id', 'status'];
    public $translatedAttributes = ['name'];
    public function image()
    {
        // return $this->morphOne(Image::class, 'imageable');
        return $this->hasOne(DoctorImage::class);
    }
    public function section()
    {
        return $this->belongsTo(Section::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
    public function patients()
    {
        return $this->hasMany(Patient::class);
    }



}
