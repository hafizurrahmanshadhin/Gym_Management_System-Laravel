<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TestimonialSocialLink extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function testimonial()
    {
        return $this->belongsTo(Testimonial::class, 'testimonial_id');
    }
}
