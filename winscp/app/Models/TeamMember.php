<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class TeamMember extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return ['sort_order' => 'integer'];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Photos seeded from the original collage live under public/images;
     * photos uploaded in the admin live on the public disk.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        if (blank($this->photo)) {
            return null;
        }

        if (str_starts_with($this->photo, 'images/')) {
            return asset(implode('/', array_map('rawurlencode', explode('/', $this->photo))));
        }

        return Storage::disk('public')->url($this->photo);
    }
}
