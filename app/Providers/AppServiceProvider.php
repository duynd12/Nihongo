<?php

namespace App\Providers;

use App\Domain\Cms\ContentType;
use App\Domain\Cms\Models\ContentRevision;
use App\Domain\Curriculum\Models\Course;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Curriculum\Models\Level;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Exercise\Models\ExerciseOption;
use App\Domain\Exercise\Models\ExerciseQuestion;
use App\Domain\Exercise\Models\QuizAttempt;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarComponent;
use App\Domain\Grammar\Models\GrammarDiagram;
use App\Domain\Grammar\Models\GrammarExample;
use App\Domain\Grammar\Models\GrammarFormationRule;
use App\Domain\Grammar\Models\GrammarMistake;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Grammar\Models\GrammarReference;
use App\Domain\Grammar\Models\GrammarSection;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Kanji\Models\KanjiWord;
use App\Domain\Media\Models\MediaAsset;
use App\Domain\Shared\Cache\ContentCache;
use App\Domain\Srs\Contracts\Scheduler;
use App\Domain\Srs\Data\SchedulingConfig;
use App\Domain\Srs\Models\VocabularyCard;
use App\Domain\Srs\Scheduling\Sm2Scheduler;
use App\Domain\Srs\Scheduling\StudyDay;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Domain\Vocabulary\Models\VocabularyExample;
use App\Policies\ContentPolicy;
use App\Policies\ContentRevisionPolicy;
use App\Policies\QuizAttemptPolicy;
use App\Policies\VocabularyCardPolicy;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Spaced repetition: swap Sm2Scheduler for another Scheduler (e.g. FSRS) here.
        $this->app->singleton(StudyDay::class, fn () => StudyDay::fromConfig());
        $this->app->singleton(Scheduler::class, fn ($app) => new Sm2Scheduler(SchedulingConfig::fromConfig(), $app->make(StudyDay::class)));
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        $this->flushContentCacheOnChange();
        $this->registerEditorialContent();
    }

    /**
     * Short morph names for revision/audit rows (not enforced, so existing
     * role assignments keep their class names) and the editorial policies.
     */
    private function registerEditorialContent(): void
    {
        Relation::morphMap([...ContentType::morphMap(), 'media' => MediaAsset::class]);

        foreach (ContentType::cases() as $type) {
            Gate::policy($type->modelClass(), ContentPolicy::class);
        }
        Gate::policy(ContentRevision::class, ContentRevisionPolicy::class);
        Gate::policy(QuizAttempt::class, QuizAttemptPolicy::class);
        Gate::policy(VocabularyCard::class, VocabularyCardPolicy::class);
    }

    /**
     * Public pages read cached content. Any write to a content table (root or child
     * row) invalidates that cache, so editors never see stale pages after a change.
     */
    protected function flushContentCacheOnChange(): void
    {
        $models = [
            Course::class, Level::class, Lesson::class,
            GrammarPoint::class, GrammarSection::class, GrammarFormationRule::class,
            GrammarComponent::class, GrammarExample::class, GrammarMistake::class, GrammarReference::class,
            GrammarDiagram::class, GrammarComparison::class,
            Vocabulary::class, VocabularyExample::class,
            Kanji::class, KanjiWord::class,
            Exercise::class, ExerciseQuestion::class, ExerciseOption::class,
        ];

        foreach ($models as $model) {
            $model::saved(fn () => ContentCache::flush());
            $model::deleted(fn () => ContentCache::flush());
        }
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
