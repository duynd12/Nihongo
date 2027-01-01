<?php

declare(strict_types=1);

namespace App\Policies;

use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Exercise\Models\Exercise;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Identity\Enums\Permission;
use App\Domain\Kanji\Models\Kanji;
use App\Domain\Vocabulary\Models\Vocabulary;
use App\Models\User;

/**
 * Editorial content (lessons, grammar, vocabulary). Editors write and submit;
 * only admins publish, unpublish and archive.
 */
final class ContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permission::AccessCms->value);
    }

    public function view(User $user, Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $content): bool
    {
        return $user->can(Permission::AccessCms->value);
    }

    public function create(User $user): bool
    {
        return $user->can(Permission::CreateContent->value);
    }

    public function update(User $user, Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $content): bool
    {
        return $user->can(Permission::UpdateContent->value);
    }

    public function preview(User $user, Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $content): bool
    {
        return $user->can(Permission::PreviewContent->value);
    }

    public function unpublish(User $user, Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $content): bool
    {
        return $user->can(Permission::PublishContent->value) && $content->status === ContentStatus::Published;
    }

    public function archive(User $user, Lesson|GrammarPoint|Vocabulary|GrammarComparison|Exercise|Kanji $content): bool
    {
        return $user->can(Permission::ArchiveContent->value) && $content->status !== ContentStatus::Archived;
    }
}
