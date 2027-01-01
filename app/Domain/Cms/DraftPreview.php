<?php

declare(strict_types=1);

namespace App\Domain\Cms;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Vocabulary\Models\Vocabulary;
use Closure;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Renders a draft exactly as the public page would show it.
 *
 * The snapshot is written to the live tables inside a transaction that is always
 * rolled back, and the public page is built with the regular public queries while
 * the content cache is bypassed and model events are muted. Nothing about the
 * draft survives the request: not in the database, not in the cache.
 */
final class DraftPreview
{
    /**
     * @template T
     *
     * @param  array<string, mixed>  $snapshot
     * @param  Closure(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji): T  $renderPublicPage
     * @return T
     */
    public function render(Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $model, array $snapshot, Closure $renderPublicPage): mixed
    {
        $connection = DB::connection($model->getConnectionName());
        $connection->beginTransaction();

        try {
            return Model::withoutEvents(function () use ($model, $snapshot, $renderPublicPage) {
                ContentType::forModel($model)->snapshotter()->apply($model, $snapshot);

                $publishedAt = $model->published_at;
                $model->forceFill([
                    'status' => ContentStatus::Published,
                    'published_at' => $publishedAt === null || $publishedAt->isFuture() ? now()->subSecond() : $publishedAt,
                ])->save();

                return ContentCache::bypass(fn () => $renderPublicPage($model->fresh() ?? $model));
            });
        } finally {
            $connection->rollBack();
        }
    }
}
