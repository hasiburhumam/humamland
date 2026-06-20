<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    use HasFactory;
    protected $table = 'plans';
    protected $fillable = [
        'id', 'name', 'type', 'price', 'icon', 'status', 'created_at', 'updated_at'
    ];

    public function planFeature()
    {
        return $this->hasMany(PlanFeature::class, 'plan_id', 'id');
    }

    public function planFeatureLimit()
    {
        return $this->hasMany(PlanFeature::class, 'plan_id', 'id')->limit(5);
    }
}
