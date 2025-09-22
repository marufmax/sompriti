<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Incident extends Model
{
    use HasFactory;

    protected $table = 'incidents';

    protected $fillable = [
        'ref_no',
        'reported_on',
        'happened_at',
        'reporter',
        'nature_of_incident',
        'description',
        'num_of_people_died',
        'num_of_people_injured',
        'is_anonymous',
        'status',
        'added_by_id',
    ];

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function socialMediaReactions()
    {
        return $this->hasMany(IncidentSocialMediaReaction::class);
    }
}

