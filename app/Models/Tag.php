<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    protected $fillable = [
        'name',
        'slug',
    ];

    public function studentProjects(): BelongsToMany
    {
        return $this->belongsToMany(StudentProject::class, 'project_tag', 'tag_id', 'project_id');
    }
}
