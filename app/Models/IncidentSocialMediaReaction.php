<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncidentSocialMediaReaction extends Model
{
    use HasFactory;

    protected $table = 'incident_social_media_reactions';

    protected $fillable = [
        'incident_id',
        'platform',
        'post_id',
        'author_name',
        'author_handle',
        'author_profile_url',
        'content',
        'media',
        'like_count',
        'share_count',
        'comment_count',
        'post_url',
        'added_by_id',
    ];

    protected $casts = [
        'media' => 'array',
    ];

    public function incident()
    {
        return $this->belongsTo(Incident::class, 'incident_id');
    }
}
