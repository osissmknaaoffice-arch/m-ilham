<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'icon_path',
        'proficiency_percentage',
        'is_tech_stack',
        'is_skill_bar',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'proficiency_percentage' => 'integer',
            'is_tech_stack' => 'boolean',
            'is_skill_bar' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * The projects that use this skill/technology.
     */
    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_technologies');
    }
}
