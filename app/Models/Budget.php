<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Budget extends Model
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'monthly_budget';

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the project associated with this monthly budget entry.
     *
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class, 'project_id');
    }

    /**
     * Scope a query to a specific project, year, and month.
     *
     * @param  Builder<Budget>  $query
     * @return Builder<Budget>
     */
    #[Scope]
    protected function of(Builder $query, int $projectId, int $year, int $month): Builder
    {
        return $query
            ->where('project_id', $projectId)
            ->where('year', $year)
            ->where('month', $month);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'project_id' => 'integer',
            'year' => 'integer',
            'month' => 'integer',
            'budget' => 'float',
            'insolation' => 'float',
        ];
    }
}
