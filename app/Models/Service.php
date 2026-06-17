<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $fillable = [
        'title', 'slug', 'short_description', 'description',
        'services_include', 'benefits', 'who_can_benefit', 'why_choose_us', 'faq',
        'image', 'hero_image', 'icon_svg',
        'stat1_num', 'stat1_label', 'stat2_num', 'stat2_label',
        'stat3_num', 'stat3_label', 'stat4_num', 'stat4_label',
        'sort_order', 'is_active', 'show_on_home',
    ];

    protected $casts = [
        'is_active'    => 'boolean',
        'show_on_home' => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->title);
            }
        });
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
