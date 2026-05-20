<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Patient extends Model
{
    use HasFactory,HasRoles;

    protected $fillable = ['name', 'phone', 'discription', 'section_id', 'Gender', 'Date_of_Birth','doctor_id'];



    public function section()
    {
        return $this->belongsTo(Section::class);
    }
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
}
