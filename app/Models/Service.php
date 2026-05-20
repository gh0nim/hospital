<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Service extends Model
{
    use HasFactory;
    use Translatable,HasRoles;
    protected $fillable = ['price', 'description', 'status'];
    protected $translatedAttributes = ['name'];

    public function offers()
    {
        $this->belongsToMany(Offer::class);
    }
}
