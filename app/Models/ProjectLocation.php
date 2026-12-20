<?php

namespace App\Models;

use Database\Factories\ProjectLocationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['name', 'type', 'address1', 'address2', 'lat', 'lng', 'active'])]
class ProjectLocation extends Model
{
    /** @use HasFactory<ProjectLocationFactory> */
    use HasFactory;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Scope a query to only include active locations.
     *
     * @param  Builder<ProjectLocation>  $query
     * @return Builder<ProjectLocation>
     */
    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('active', 1);
    }

    /**
     * Get the formatted full address for the location.
     */
    public function fullAddress(): string
    {
        return implode(', ', array_filter([
            $this->address1,
            $this->address2,
        ], fn (?string $line): bool => $line !== null && trim($line) !== ''));
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'lat' => 'float',
            'lng' => 'float',
            'active' => 'boolean',
        ];
    }
}
