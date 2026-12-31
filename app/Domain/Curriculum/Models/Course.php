<?php

declare(strict_types=1);

namespace App\Domain\Curriculum\Models;

use App\Domain\Cms\Concerns\HasPublicationStatus;
use Database\Factories\CourseFactory;
use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property string $slug
 * @property string $title_vi
 * @property string|null $description_vi
 * @property int $sort_order
 * @property string|null $seo_title
 * @property string|null $seo_description
 */
#[UseFactory(CourseFactory::class)]
#[Guarded(['id', 'status', 'published_at'])]
class Course extends Model
{
    /** @use HasFactory<CourseFactory> */
    use HasFactory, HasPublicationStatus, SoftDeletes;

    /** @return HasMany<Level, $this> */
    public function levels(): HasMany
    {
        return $this->hasMany(Level::class)->orderBy('sort_order');
    }
}
