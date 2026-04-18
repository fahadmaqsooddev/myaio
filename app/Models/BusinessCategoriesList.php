<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BusinessCategoriesList extends Model
{
    use HasFactory;

    protected $table = 'business_categories_list';

    protected $fillable = [
        'id',
        'name',
        'description',
        'status'
    ];

    protected $casts = [
        'id' => 'integer',
    ];

    // Relationships
    public function primaryBusinesses()
    {
        return $this->hasMany(PrimaryBusiness::class, 'bcl_id');
    }

    public function secondaryBusinesses()
    {
        return $this->hasMany(SecondaryBusiness::class, 'bcl_id');
    }
}
