<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Difficulty extends Model {
    protected $fillable = ['name', 'badge_color'];
    public function hikes() { return $this->hasMany(Hike::class); }
}