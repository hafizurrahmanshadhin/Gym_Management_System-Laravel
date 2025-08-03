<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trainer extends Model {
    use HasFactory;
    protected $guarded = [];

    public function trainerNutritions() {
        return $this->belongsTo(TrainnerNutrition::class, 'trainner_nutrition_id');
    }

    public function trainerSocialLink() {
        return $this->hasMany(TrainerSocialLink::class, 'trainer_id');
    }
}
