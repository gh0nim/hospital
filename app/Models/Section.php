<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Section extends Model
{
    use HasFactory,HasRoles;
    use Translatable;
    public $translatedAttributes = ['name', 'description'];
    protected $fillable = ['id','name', 'description', 'created_at', 'updated_at'];



    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }
    public function patients()
    {
        return $this->hasMany(Patient::class);
    }
}
