<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class StudentProject extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'student_name',
        'study_program',
        'year',
        'description',
        'thumbnail_path',
        'repository_url',
        'demo_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
        ];
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'project_tag', 'project_id', 'tag_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published');
    }

    public function thumbnailUrl(): string
    {
        if ($this->thumbnail_path && is_file(public_path($this->thumbnail_path))) {
            return asset($this->thumbnail_path);
        }

        return asset('images/project-placeholder-1.svg');
    }
}
