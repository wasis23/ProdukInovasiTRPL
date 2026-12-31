<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $fillable = [
        'instagram_url',
        'tiktok_url',
        'tentang_title',
        'tentang_description',
        'tentang_image',
        'tentang_accreditation',
        'tentang_degree',
        'tentang_video_url',
        'tentang_video_caption',
        'tentang_vision',
        'tentang_missions',
        'tentang_goals',
        'tefa_title',
        'tefa_description',
        'tefa_image',
        'tefa_whatsapp_number',
    ];

    protected function casts(): array
    {
        return [
            'tentang_missions' => 'array',
            'tentang_goals' => 'array',
        ];
    }

    public static function getSolo()
    {
        return static::firstOrCreate(['id' => 1], [
            'instagram_url' => 'https://instagram.com/trpl_innovation',
            'tiktok_url' => 'https://tiktok.com/@trpl_innovation',
        ]);
    }
}
