<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'estimated_time',
        'type_id',
        'status_id',
        'business_id',
        'price',
        'visual_order',
        'recommendations',
        'require_appointment',
        'service_color',
        'category_id'
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['name'])) {
            $query->where('name', 'like', "%{$filters['name']}%");
        }
        if (!empty($filters['business_id'])) {
            $query->where('business_id', $filters['business_id']);
        }
    }

    public function scopeInclude($query, array $includes)
    {
        return $query->with($includes);
    }
}
