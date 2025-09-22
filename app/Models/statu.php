<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Status extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'group'
    ];

    public function users()
    {
        return $this->hasMany(User::class);
    }

    public function businesses()
    {
        return $this->hasMany(Business::class);
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function categories()
    {
        return $this->hasMany(Category::class);
    }

    public function plans()
    {
        return $this->hasMany(Plan::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['group'])) {
            $query->where('group', $filters['group']);
        }
    }

    public function scopeInclude($query, array $includes)
    {
        return $query->with($includes);
    }
}
