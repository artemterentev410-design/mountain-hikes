<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Hike extends Model {
    protected $fillable = ['title', 'region', 'distance_km', 'elevation_gain', 'description', 'photo', 'difficulty_id'];
    public function difficulty() { return $this->belongsTo(Difficulty::class); }
    public function gears() { return $this->belongsToMany(Gear::class); }
}