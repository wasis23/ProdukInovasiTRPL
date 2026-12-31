<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    protected $fillable = [
        'title',
        'title_en',
        'slug',
        'category',
        'category_en',
        'excerpt',
        'excerpt_en',
        'content',
        'content_en',
        'cover_image',
        'is_published',
        'published_at',
    ];


    public function localizedTitle(): string
    {
        return $this->localizedValue('title', 'title_en');
    }

    public function localizedCategory(): string
    {
        return $this->localizedValue('category', 'category_en');
    }

    public function localizedExcerpt(): string
    {
        return $this->localizedValue('excerpt', 'excerpt_en');
    }

    public function localizedContent(): string
    {
        return $this->localizedValue('content', 'content_en');
    }

    private function localizedValue(string $indonesianField, string $englishField): string
    {
        if (app()->getLocale() === 'en') {
            return filled($this->{$englishField})
                ? $this->{$englishField}
                : (string) ($this->{$indonesianField} ?? '');
        }

        return (string) ($this->{$indonesianField} ?? '');
    }

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('is_published', true)
            ->where(function (Builder $query) {
                $query->whereNull('published_at')
                    ->orWhere('published_at', '<=', now());
            });
    }
}
