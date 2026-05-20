<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class AppointmentTranslation extends Model
{
    use HasFactory,HasRoles;
    protected $fillable = ['name', 'appointment_id'];

    public $timestamps = false;
}
