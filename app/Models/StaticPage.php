<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StaticPage extends Model
{
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'title_tr',
        'title_en',
        'body_tr',
        'body_en',
        'meta_title_tr',
        'meta_title_en',
        'meta_description_tr',
        'meta_description_en',
        'menu_position',
        'is_active',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function localizedTitle(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'en') {
            return $this->title_en ?: $this->title_tr;
        }

        return $this->title_tr ?: $this->title_en ?: '';
    }

    public function localizedBody(?string $locale = null): string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'en') {
            return $this->body_en ?: $this->body_tr;
        }

        return $this->body_tr ?: $this->body_en ?: '';
    }

    public function localizedMetaTitle(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'en') {
            return $this->meta_title_en ?: $this->meta_title_tr;
        }

        return $this->meta_title_tr ?: $this->meta_title_en;
    }

    public function localizedMetaDescription(?string $locale = null): ?string
    {
        $locale = $locale ?? app()->getLocale();

        if ($locale === 'en') {
            return $this->meta_description_en ?: $this->meta_description_tr;
        }

        return $this->meta_description_tr ?: $this->meta_description_en;
    }
}
