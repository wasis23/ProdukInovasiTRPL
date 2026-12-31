<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Dosen extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getSlugAttribute(): string
    {
        return Str::slug($this->name);
    }

    protected function casts(): array
    {
        return [
            'education_background' => 'array',
            'certifications' => 'array',
            'research_interests' => 'array',
            'social_media' => 'array',
            'courses' => 'array',
            'publications' => 'array',
            'books' => 'array',
            'intellectual_properties' => 'array',
            'grants' => 'array',
            'researches' => 'array',
            'community_services' => 'array',
        ];
    }

    protected $fillable = [
        'user_id',
        'name',
        'nidn',
        'jabatan',
        'keahlian',
        'education_background',
        'certifications',
        'research_interests',
        'social_media',
        'courses',
        'photo',
        'email',
        'sinta_id',
        'sinta_score',
        'google_scholar_h_index',
        'scopus_h_index',
        'publications',
        'books',
        'intellectual_properties',
        'grants',
        'researches',
        'community_services',
    ];
}
