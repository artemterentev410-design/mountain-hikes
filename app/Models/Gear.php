<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Gear extends Model {
    protected $fillable = ['name'];
    public function hikes() { return $this->belongsToMany(Hike::class); }
}