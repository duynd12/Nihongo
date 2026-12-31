<?php

use App\Domain\Cms\ContentType;
use App\Domain\Cms\Enums\ContentStatus;
use App\Domain\Cms\Models\ContentRevision;
use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Identity\Enums\Role;
use App\Models\User;
use Inertia\Testing\AssertableInertia as Assert;

function comparisonUser(Role $role): User
{
    return User::factory()->create()->assignRole($role->value);
}

/** Two published grammar points in the same level, and a published comparison of them. */
function publishedComparison(): GrammarComparison
{
    $lesson = Lesson::factory()->create();
    $a = GrammarPoint::factory()->forLesson($lesson)->withAllSections()->create();
    $b = GrammarPoint::factory()->forLesson($lesson)->withAllSections()->create();

    return GrammarComparison::factory()->comparing($a, $b)->create();
}

function comparisonPayload(GrammarComparison $comparison, array $overrides = []): array
{
    return array_replace(ContentType::Comparison->snapshotter()->snapshot($comparison->fresh()), $overrides);
}

it('round-trips a comparison through a snapshot, keeping the column order', function () {
    $comparison = publishedComparison();
    $snapshotter = ContentType::Comparison->snapshotter();
    $snapshot = $snapshotter->snapshot($comparison);
    $ids = $snapshot['grammar_point_ids'];

    $snapshotter->apply($comparison, [...$snapshot, 'grammar_point_ids' => array_reverse($ids)]);
    expect($snapshotter->snapshot($comparison->fresh())['grammar_point_ids'])->toBe(array_reverse($ids));

    $snapshotter->apply($comparison, $snapshot);
    expect($snapshotter->snapshot($comparison->fresh()))->toEqual($snapshot);
});

it('rejects a column linked to a grammar point that is not being compared', function () {
    $comparison = publishedComparison();
    $other = GrammarPoint::factory()->forLesson(Lesson::factory()->create())->create();
    $payload = comparisonPayload($comparison);
    $payload['definition']['items'][0]['grammar_slug'] = $other->slug;

    $this->actingAs(comparisonUser(Role::Editor))
        ->put(route('admin.content.update', ['comparison', $comparison->id]), $payload)
        ->assertSessionHasErrors('definition');

    expect(ContentRevision::count())->toBe(0);
});

it('needs two to four distinct grammar points', function (array $ids) {
    $comparison = publishedComparison();

    $this->actingAs(comparisonUser(Role::Editor))
        ->put(route('admin.content.update', ['comparison', $comparison->id]), comparisonPayload($comparison, ['grammar_point_ids' => $ids]))
        ->assertSessionHasErrors();
})->with([
    'one' => [[1]],
    'duplicate' => fn () => [[GrammarPoint::query()->value('id'), GrammarPoint::query()->value('id')]],
]);

it('rejects a comparison diagram that breaks the schema', function () {
    $comparison = publishedComparison();

    $this->actingAs(comparisonUser(Role::Editor))
        ->put(route('admin.content.update', ['comparison', $comparison->id]), comparisonPayload($comparison, ['definition' => ['items' => []]]))
        ->assertSessionHasErrors('definition');
});

it('publishes an edited comparison only after another person approves it, and shows the changes', function () {
    $comparison = publishedComparison();
    $editor = comparisonUser(Role::Editor);
    $admin = comparisonUser(Role::Admin);

    $this->actingAs($editor)
        ->put(route('admin.content.update', ['comparison', $comparison->id]), comparisonPayload($comparison, ['title_vi' => 'Tiêu đề mới']))
        ->assertSessionHasNoErrors();
    expect($comparison->fresh()->title_vi)->not->toBe('Tiêu đề mới');

    $this->get(route('admin.content.edit', ['comparison', $comparison->id]))
        ->assertInertia(fn (Assert $page) => $page
            ->component('admin/content/Edit')
            ->where('revision.changes.0.path', 'title_vi')
            ->where('revision.changes.0.after', 'Tiêu đề mới'));

    $revision = ContentRevision::sole();
    $this->post(route('admin.revisions.submit', $revision))->assertSessionHasNoErrors();
    $this->actingAs($admin)->post(route('admin.revisions.publish', $revision))->assertSessionHasNoErrors();

    $this->get(route('comparisons.show', $comparison->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('comparison.title_vi', 'Tiêu đề mới'));
});

it('blocks publishing while a compared grammar point is still unpublished', function () {
    $lesson = Lesson::factory()->create();
    $a = GrammarPoint::factory()->forLesson($lesson)->withAllSections()->create();
    $b = GrammarPoint::factory()->forLesson($lesson)->withAllSections()->create(['status' => ContentStatus::Draft, 'published_at' => null]);
    $comparison = GrammarComparison::factory()->comparing($a, $b)->create(['status' => ContentStatus::Draft, 'published_at' => null]);

    $this->actingAs(comparisonUser(Role::Editor))
        ->put(route('admin.content.update', ['comparison', $comparison->id]), comparisonPayload($comparison, ['title_vi' => 'Sửa']));
    $revision = ContentRevision::sole();
    $this->post(route('admin.revisions.submit', $revision));

    $this->actingAs(comparisonUser(Role::Admin))
        ->post(route('admin.revisions.publish', $revision))
        ->assertSessionHasErrors('workflow');

    expect($comparison->fresh()->status)->not->toBe(ContentStatus::Published)
        ->and($revision->fresh()->status->value)->toBe('pending_review');
});

it('lists comparisons in the CMS', function () {
    $comparison = publishedComparison();

    $this->actingAs(comparisonUser(Role::Editor))
        ->get(route('admin.content.index', 'comparison'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('items', 1)->where('items.0.id', $comparison->id));
});

it('refreshes the public page when only the compared grammar points change', function () {
    $comparison = publishedComparison();
    $lesson = Lesson::factory()->create(['level_id' => $comparison->level_id]);
    $third = GrammarPoint::factory()->forLesson($lesson)->withAllSections()->create();

    $this->get(route('comparisons.show', $comparison->slug))
        ->assertInertia(fn (Assert $page) => $page->has('comparison.grammar', 2));

    $snapshotter = ContentType::Comparison->snapshotter();
    $snapshot = $snapshotter->snapshot($comparison);
    $snapshotter->apply($comparison, [...$snapshot, 'grammar_point_ids' => [...$snapshot['grammar_point_ids'], $third->id]]);

    $this->get(route('comparisons.show', $comparison->slug))
        ->assertInertia(fn (Assert $page) => $page->has('comparison.grammar', 3));
});
