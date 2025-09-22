<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customization extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_id',
        'name',
        'slogan',
        'description_business',
        'primary_color',
        'secondary_color',
        'background_color',
        'text_color',
        'logo',
        'favicon',
        'welcome_message',
        'confirmation_message',
        'cancellation_message'
    ];

    public function business()
    {
        return $this->belongsTo(Business::class);
    }

    public function scopeFilter($query, array $filters)
    {
        if (!empty($filters['business_id'])) {
            $query->where('business_id', $filters['business_id']);
        }
    }

    public function scopeInclude($query, array $includes)
    {
        return $query->with($includes);
    }
}
