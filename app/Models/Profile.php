<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $guarded = [];

    public function educations()
    {
        return $this->hasMany(Education::class)->orderByDesc('start_year');
    }
    public function experiences()
    {
        return $this->hasMany(Experience::class)->orderByDesc('start_year');
    }
    public function skills()
    {
        return $this->hasMany(Skill::class)->orderByDesc('level');
    }
    public function achievements()
    {
        return $this->hasMany(Achievement::class)->orderByDesc('year');
    }
    public function projects()
    {
        return $this->hasMany(Project::class)->latest();
    }
    public function socialLinks()
    {
        return $this->hasMany(SocialLink::class);
    }
}
