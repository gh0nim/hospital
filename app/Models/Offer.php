<?php

namespace App\Models;

use Astrotomic\Translatable\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Traits\HasRoles;

class Offer extends Model
{
    use HasFactory,HasRoles;
    use Translatable;
    protected $fillable = ['total_before_discount', 'discount_value', 'total_after_discount', 'tax_rate', 'total_with_tax'];
    protected $translatedAttributes = ['name'];

    public function services()
    {
        $this->hasMany(Service::class);
    }
}
