<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Spatie\Translatable\HasTranslations;

class Result extends Model
{
    use HasTranslations;

    protected $guarded = [];

    public array $translatable = ['title', 'description', 'link'];

    protected function casts(): array
    {
        return ['is_published' => 'boolean', 'sort_order' => 'integer'];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (blank($this->image)) {
            return null;
        }

        return str_starts_with($this->image, 'images/') ? asset($this->image) : Storage::disk('public')->url($this->image);
    }

    public function getFileUrlAttribute(): ?string
    {
        return filled($this->file) ? Storage::disk('public')->url($this->file) : null;
    }
}
