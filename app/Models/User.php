<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    protected $fillable = ['name', 'email', 'password', 'role_id', 'plan_id'];

    // Relationships
    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function agendas()
    {
        return $this->hasMany(Agenda::class);
    }

    public function customizations()
    {
        return $this->hasMany(Customization::class);
    }

    // Scopes
    public function scopeFilter($query, $filters)
    {
        if (isset($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }
        if (isset($filters['email'])) {
            $query->where('email', $filters['email']);
        }
    }

    public function scopeInclude($query, $includes)
    {
        if (in_array('role', $includes)) {
            $query->with('role');
        }
        if (in_array('plan', $includes)) {
            $query->with('plan');
        }
        if (in_array('agendas', $includes)) {
            $query->with('agendas');
        }
        if (in_array('customizations', $includes)) {
            $query->with('customizations');
        }
    }
}
