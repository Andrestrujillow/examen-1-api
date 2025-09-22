<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'status_id',
        'plan_id',
        'service_type_id'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function customizations()
    {
        return $this->hasMany(Customization::class);
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['name'])) {
            $query->where('name', 'like', "%{$filters['name']}%");
        }
        if (!empty($filters['status_id'])) {
            $query->where('status_id', $filters['status_id']);
        }
    }

    public function scopeInclude($query, array $includes)
    {
        return $query->with($includes);
    }
}
