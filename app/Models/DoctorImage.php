<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class DoctorImage extends Model
{
    use HasFactory,HasRoles;

    protected $fillable = ['doctor_id', 'file_name'];

    public function doctorImage()
    {
        // return $this->morphTo(Doctor::class);
        return $this->hasOne(Doctor::class);
    }

}
