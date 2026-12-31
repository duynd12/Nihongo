<?php

use App\Domain\Cms\ContentType;
use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Cms\Enums\RevisionStatus;
use App\Domain\Cms\Models\AuditLog;
use App\Domain\Cms\Models\ContentRevision;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Identity\Enums\Role;
use App\Models\User;
use Database\Seeders\DemoContentSeeder;
use Inertia\Testing\AssertableInertia as Assert;

function cmsUser(Role $role): User
{
    return User::factory()->create()->assignRole($role->value);
}

/** The editor form payload for an existing grammar point, with overrides. */
function grammarPayload(GrammarPoint $grammar, array $overrides = []): array
{
    return array_replace_recursive(ContentType::Grammar->snapshotter()->snapshot($grammar->fresh()), $overrides);
}

function publishedGrammar(): GrammarPoint
{
    return GrammarPoint::factory()->forLesson(Lesson::factory()->create())->withAllSections()->create();
}

it('keeps the public page unchanged while a published grammar point is being edited', function () {
    $grammar = publishedGrammar();
    $editor = cmsUser(Role::Editor);

    $this->actingAs($editor)
        ->put(route('admin.content.update', ['grammar', $grammar->id]), grammarPayload($grammar, ['meaning_vi' => 'Nghĩa mới']))
        ->assertSessionHasNoErrors()
        ->assertRedirect();

    expect($grammar->fresh()->meaning_vi)->toBe('N là N');

    $revision = ContentRevision::sole();
    expect($revision->status)->toBe(RevisionStatus::Draft)
        ->and($revision->version)->toBe(1)
        ->and($revision->snapshot['meaning_vi'])->toBe('Nghĩa mới')
        ->and($revision->author_id)->toBe($editor->id);

    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page->where('grammar.meaning_vi', 'N là N'));
});

it('publishes a reviewed draft atomically and supersedes the previous version', function () {
    $grammar = publishedGrammar();
    $editor = cmsUser(Role::Editor);
    $admin = cmsUser(Role::Admin);

    $this->actingAs($editor)->put(route('admin.content.update', ['grammar', $grammar->id]), grammarPayload($grammar, ['meaning_vi' => 'Bản 1']));
    $first = ContentRevision::sole();
    $this->post(route('admin.revisions.submit', $first))->assertSessionHasNoErrors();
    $this->actingAs($admin)->post(route('admin.revisions.publish', $first))->assertSessionHasNoErrors();

    expect($grammar->fresh()->meaning_vi)->toBe('Bản 1')
        ->and($grammar->fresh()->editorial_reviewed_by)->toBe($admin->id)
        ->and($first->fresh()->status)->toBe(RevisionStatus::Published);

    $this->actingAs($editor)->put(route('admin.content.update', ['grammar', $grammar->id]), grammarPayload($grammar, ['meaning_vi' => 'Bản 2']));
    $second = ContentRevision::query()->where('version', 2)->sole();
    $this->post(route('admin.revisions.submit', $second));
    $this->actingAs($admin)->post(route('admin.revisions.publish', $second))->assertSessionHasNoErrors();

    expect($first->fresh()->status)->toBe(RevisionStatus::Superseded)
        ->and($second->fresh()->status)->toBe(RevisionStatus::Published);

    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page->where('grammar.meaning_vi', 'Bản 2'));

    expect(AuditLog::query()->pluck('action')->all())->toContain('revision.submitted', 'revision.published');
});

it('never lets editors publish, and never lets anyone approve their own revision', function () {
    $grammar = publishedGrammar();
    $editor = cmsUser(Role::Editor);
    $admin = cmsUser(Role::Admin);

    $this->actingAs($admin)->put(route('admin.content.update', ['grammar', $grammar->id]), grammarPayload($grammar, ['meaning_vi' => 'Tự viết']));
    $revision = ContentRevision::sole();
    $this->post(route('admin.revisions.submit', $revision));

    $this->actingAs($editor)->post(route('admin.revisions.publish', $revision))->assertForbidden();
    $this->actingAs($admin)->post(route('admin.revisions.publish', $revision))->assertForbidden();
    $this->actingAs($admin)->post(route('admin.revisions.reject', $revision), ['note' => 'Tự trả lại'])->assertForbidden();

    expect($grammar->fresh()->meaning_vi)->toBe('N là N')
        ->and($revision->fresh()->status)->toBe(RevisionStatus::PendingReview);
});

it('blocks publishing until the required teaching sections are written', function () {
    $grammar = publishedGrammar();
    $editor = cmsUser(Role::Editor);

    $payload = grammarPayload($grammar);
    $payload['sections']['particles'] = null;
    $this->actingAs($editor)->put(route('admin.content.update', ['grammar', $grammar->id]), $payload)->assertSessionHasNoErrors();
    $revision = ContentRevision::sole();
    $this->post(route('admin.revisions.submit', $revision));

    $this->actingAs(cmsUser(Role::Admin))
        ->post(route('admin.revisions.publish', $revision))
        ->assertSessionHasErrors('workflow');

    expect($revision->fresh()->status)->toBe(RevisionStatus::PendingReview);
});

it('rejects invalid diagrams and furigana when a draft is saved', function () {
    $grammar = publishedGrammar();

    $payload = grammarPayload($grammar, ['structure_ja' => '{私|わたし']);
    $payload['diagrams'] = [['type' => 'action_flow', 'title_vi' => null, 'caption_vi' => null, 'definition' => ['nodes' => 'not a list']]];

    $this->actingAs(cmsUser(Role::Editor))
        ->put(route('admin.content.update', ['grammar', $grammar->id]), $payload)
        ->assertSessionHasErrors(['structure_ja', 'diagrams.0']);

    expect(ContentRevision::count())->toBe(0);
});

it('returns a rejected draft to its author with a note, and editing reopens it', function () {
    $grammar = publishedGrammar();
    $editor = cmsUser(Role::Editor);

    $this->actingAs($editor)->put(route('admin.content.update', ['grammar', $grammar->id]), grammarPayload($grammar, ['meaning_vi' => 'Cần sửa']));
    $revision = ContentRevision::sole();
    $this->post(route('admin.revisions.submit', $revision));

    $admin = cmsUser(Role::Admin);
    $this->actingAs($admin)->post(route('admin.revisions.reject', $revision), ['note' => ''])->assertSessionHasErrors('note');
    $this->actingAs($admin)->post(route('admin.revisions.reject', $revision), ['note' => 'Ví dụ 2 dùng sai trợ từ.'])->assertSessionHasNoErrors();

    expect($revision->fresh())
        ->status->toBe(RevisionStatus::Rejected)
        ->review_note->toBe('Ví dụ 2 dùng sai trợ từ.');

    $this->actingAs($editor)->put(route('admin.content.update', ['grammar', $grammar->id]), grammarPayload($grammar, ['meaning_vi' => 'Đã sửa']));

    expect(ContentRevision::count())->toBe(1)
        ->and($revision->fresh()->status)->toBe(RevisionStatus::Draft);
});

it('creates new content as a hidden draft that appears publicly only after review', function () {
    $lesson = Lesson::factory()->create();
    $editor = cmsUser(Role::Editor);
    $payload = ContentType::Grammar->snapshotter()->normalize([]);
    $payload = [...$payload,
        'level_id' => $lesson->level_id, 'lesson_id' => $lesson->id, 'slug' => 'vte-imasu',
        'title_vi' => 'Đang làm', 'structure_ja' => 'Vて います', 'meaning_vi' => 'Đang V',
        'sections' => array_map(fn () => 'Giải thích.', $payload['sections']),
    ];

    $this->actingAs($editor)->post(route('admin.content.store', 'grammar'), $payload)->assertSessionHasNoErrors();

    $grammar = GrammarPoint::query()->where('slug', 'vte-imasu')->sole();
    expect($grammar->status)->toBe(ContentStatus::Draft);
    $this->get(route('grammar.show', 'vte-imasu'))->assertNotFound();

    $revision = ContentRevision::sole();
    $this->post(route('admin.revisions.submit', $revision));
    expect($grammar->fresh()->status)->toBe(ContentStatus::PendingReview);

    $this->actingAs(cmsUser(Role::Admin))->post(route('admin.revisions.publish', $revision))->assertSessionHasNoErrors();
    $this->get(route('grammar.show', 'vte-imasu'))->assertOk();
});

it('restores an old version as a new draft that still needs review', function () {
    $grammar = publishedGrammar();
    $editor = cmsUser(Role::Editor);
    $admin = cmsUser(Role::Admin);

    foreach (['Bản A', 'Bản B'] as $meaning) {
        $this->actingAs($editor)->put(route('admin.content.update', ['grammar', $grammar->id]), grammarPayload($grammar, ['meaning_vi' => $meaning]));
        $revision = ContentRevision::query()->open()->sole();
        $this->post(route('admin.revisions.submit', $revision));
        $this->actingAs($admin)->post(route('admin.revisions.publish', $revision));
    }

    $old = ContentRevision::query()->where('version', 1)->sole();
    $this->actingAs($editor)->post(route('admin.revisions.restore', $old))->assertForbidden();
    $this->actingAs($admin)->post(route('admin.revisions.restore', $old))->assertSessionHasNoErrors();

    $restored = ContentRevision::query()->where('version', 3)->sole();
    expect($restored->status)->toBe(RevisionStatus::Draft)
        ->and($restored->snapshot['meaning_vi'])->toBe('Bản A')
        ->and($grammar->fresh()->meaning_vi)->toBe('Bản B');
});

it('previews a draft through the public page without saving or caching it', function () {
    $grammar = publishedGrammar();
    $editor = cmsUser(Role::Editor);
    $this->actingAs($editor)->put(route('admin.content.update', ['grammar', $grammar->id]), grammarPayload($grammar, ['meaning_vi' => 'Bản nháp bí mật']));

    // Warm the public cache with the published version first.
    $this->get(route('grammar.show', $grammar->slug));

    $this->get(route('admin.content.preview', ['grammar', $grammar->id]))
        ->assertOk()
        ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/grammar/Show')
            ->where('grammar.meaning_vi', 'Bản nháp bí mật')
            ->where('preview.label', 'Phiên bản 1 · Bản nháp'));

    expect($grammar->fresh()->meaning_vi)->toBe('N là N');

    auth()->logout();
    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page->where('grammar.meaning_vi', 'N là N'));
});

it('previews unpublished content without making it public', function () {
    $grammar = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->draft()->create();

    $this->actingAs(cmsUser(Role::Editor))
        ->get(route('admin.content.preview', ['grammar', $grammar->id]))
        ->assertOk();

    expect($grammar->fresh()->status)->toBe(ContentStatus::Draft);
    auth()->logout();
    $this->get(route('grammar.show', $grammar->slug))->assertNotFound();
});

it('lets only admins unpublish and archive, and logs it', function () {
    $grammar = publishedGrammar();

    $this->actingAs(cmsUser(Role::Editor))->post(route('admin.content.unpublish', ['grammar', $grammar->id]))->assertForbidden();
    $this->actingAs(cmsUser(Role::Admin))->post(route('admin.content.unpublish', ['grammar', $grammar->id]))->assertSessionHasNoErrors();

    expect($grammar->fresh()->status)->toBe(ContentStatus::Draft);
    $this->get(route('grammar.show', $grammar->slug))->assertNotFound();

    $this->post(route('admin.content.archive', ['grammar', $grammar->id]));
    expect($grammar->fresh()->status)->toBe(ContentStatus::Archived)
        ->and(AuditLog::query()->pluck('action')->all())->toContain('content.unpublished', 'content.archived');
});

it('keeps students and guests out of the CMS', function () {
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    $this->actingAs(cmsUser(Role::Student))->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs(cmsUser(Role::Student))->get(route('admin.content.index', 'grammar'))->assertForbidden();
    $this->actingAs(cmsUser(Role::Editor))->get(route('admin.users.index'))->assertForbidden();
    $this->actingAs(cmsUser(Role::Editor))->get(route('admin.audit-logs.index'))->assertForbidden();
});

it('lists content with its open revision for editors', function () {
    $grammar = publishedGrammar();
    $editor = cmsUser(Role::Editor);
    $this->actingAs($editor)->put(route('admin.content.update', ['grammar', $grammar->id]), grammarPayload($grammar));

    $this->get(route('admin.content.index', ['grammar', 'q' => 'N は']))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/content/Index')
            ->has('items', 1)
            ->where('items.0.open_revision.status', 'draft'));

    $this->get(route('admin.content.edit', ['grammar', $grammar->id]))
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/content/Edit')
            ->where('can.publish', false)
            ->where('can.submit', true)
            ->has('options.sections', 9));
});

it('round-trips every part of a grammar point through a snapshot', function () {
    $this->seed(DemoContentSeeder::class);
    $grammar = GrammarPoint::query()->where('slug', 'vte-agemasu')->sole();
    $snapshotter = ContentType::Grammar->snapshotter();

    $before = $snapshotter->snapshot($grammar);
    $snapshotter->apply($grammar, $before);

    expect($snapshotter->snapshot($grammar->fresh()))->toBe($before)
        ->and($before['diagrams'])->not->toBeEmpty()
        ->and($before['relations'])->not->toBeEmpty();
});

it('lets admins change roles, but not their own, and logs it', function () {
    $admin = cmsUser(Role::Admin);
    $student = cmsUser(Role::Student);

    $this->actingAs($admin)->put(route('admin.users.role', $student), ['role' => 'editor'])->assertSessionHasNoErrors();
    expect($student->fresh()->hasRole('editor'))->toBeTrue();

    $this->put(route('admin.users.role', $admin), ['role' => 'student'])->assertSessionHasErrors('role');
    expect($admin->fresh()->hasRole('admin'))->toBeTrue()
        ->and(AuditLog::query()->where('action', 'user.role_changed')->count())->toBe(1);
});

it('never updates or deletes audit log rows', function () {
    $log = AuditLog::query()->create(['action' => 'test']);

    expect(fn () => $log->update(['action' => 'changed']))->toThrow(LogicException::class)
        ->and(fn () => $log->delete())->toThrow(LogicException::class);
});
