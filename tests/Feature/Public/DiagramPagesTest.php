<?php

use App\Domain\Curriculum\Models\Lesson;
use App\Domain\Grammar\Enums\DiagramType;
use App\Domain\Grammar\Models\GrammarComparison;
use App\Domain\Grammar\Models\GrammarPoint;
use Database\Seeders\DemoContentSeeder;
use Illuminate\Support\Facades\Log;
use Inertia\Testing\AssertableInertia as Assert;

/** @return array<string, mixed> */
function validTimeline(): array
{
    return [
        'sentence' => ['ja' => '{食|た}べてから、{寝|ね}ます。', 'vi' => 'Ăn xong rồi ngủ.'],
        'events' => [
            ['id' => 'eat', 'ja' => '{食|た}べて', 'vi' => 'ăn', 'role' => 'action', 'explanation_vi' => 'Việc trước.'],
            ['id' => 'sleep', 'ja' => '{寝|ね}ます', 'vi' => 'ngủ', 'role' => 'action', 'explanation_vi' => 'Việc sau.'],
        ],
    ];
}

function publicGrammar(): GrammarPoint
{
    return GrammarPoint::factory()->forLesson(Lesson::factory()->create())->create();
}

it('sends valid diagrams with the grammar page, with role labels', function () {
    $grammar = publicGrammar();
    $grammar->diagrams()->create(['type' => DiagramType::Timeline, 'title_vi' => 'Trình tự', 'definition' => validTimeline()]);

    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page
            ->has('grammar.diagrams', 1)
            ->where('grammar.diagrams.0.type', 'timeline')
            ->where('grammar.diagrams.0.type_label', DiagramType::Timeline->label())
            ->where('grammar.diagrams.0.definition.events.1.id', 'sleep')
            ->where('grammar.role_labels.actor', 'Người thực hiện'));
});

it('leaves an invalid diagram out of the page and logs it', function () {
    Log::spy();
    $grammar = publicGrammar();
    $broken = validTimeline();
    $broken['connectors'] = [['from' => 'sleep', 'to' => 'eat', 'label_vi' => 'ngược']];
    $grammar->diagrams()->create(['type' => DiagramType::Timeline, 'title_vi' => 'Hỏng', 'definition' => $broken, 'sort_order' => 1]);
    $grammar->diagrams()->create(['type' => DiagramType::Timeline, 'title_vi' => 'Đúng', 'definition' => validTimeline(), 'sort_order' => 2]);

    $this->get(route('grammar.show', $grammar->slug))
        ->assertInertia(fn (Assert $page) => $page
            ->has('grammar.diagrams', 1)
            ->where('grammar.diagrams.0.title_vi', 'Đúng'));

    Log::shouldHaveReceived('warning')->withArgs(fn (string $message) => str_contains($message, 'Invalid grammar diagram'))->once();
});

it('shows a comparison whose grammar points are all public, and links it from them', function () {
    $a = publicGrammar();
    $b = publicGrammar();
    $comparison = GrammarComparison::factory()->comparing($a, $b)->create();

    $this->get(route('comparisons.show', $comparison->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page
            ->component('public/comparison/Show')
            ->where('comparison.diagram.type', 'comparison')
            ->has('comparison.grammar', 2)
            ->where("comparison.grammar_urls.{$a->slug}", route('grammar.show', $a->slug)));

    $this->get(route('grammar.show', $a->slug))
        ->assertInertia(fn (Assert $page) => $page->where('grammar.comparisons.0.slug', $comparison->slug));

    $this->get(route('sitemap'))->assertSee(route('comparisons.show', $comparison->slug), false);
});

it('hides a comparison that would reveal a non-public grammar point', function (string $state) {
    $public = publicGrammar();
    $hidden = publicGrammar();
    $comparison = GrammarComparison::factory()->comparing($public, $hidden)->create();

    match ($state) {
        'draft' => $hidden->forceFill(['status' => 'draft'])->save(),
        'deleted' => $hidden->delete(),
    };

    $this->get(route('comparisons.show', $comparison->slug))->assertNotFound();
    $this->get(route('sitemap'))->assertDontSee(route('comparisons.show', $comparison->slug), false);
    $this->get(route('grammar.show', $public->slug))
        ->assertInertia(fn (Assert $page) => $page->has('grammar.comparisons', 0));
})->with(['draft', 'deleted']);

it('hides an unpublished comparison', function () {
    $comparison = GrammarComparison::factory()->comparing(publicGrammar(), publicGrammar())->draft()->create();

    $this->get(route('comparisons.show', $comparison->slug))->assertNotFound();
});

it('shows the comparison page without the table when its definition is invalid', function () {
    Log::spy();
    $comparison = GrammarComparison::factory()->comparing(publicGrammar(), publicGrammar())->create();
    $comparison->update(['definition' => ['items' => [], 'dimensions' => []]]);

    $this->get(route('comparisons.show', $comparison->slug))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->where('comparison.diagram', null));
});

it('seeds demo diagrams that all pass validation and render', function () {
    $this->seed(DemoContentSeeder::class);

    foreach (['n1-wa-n2-desu' => 2, 'vte-agemasu' => 2, 'vte-kuremasu' => 1, 'vte-moraimasu' => 1, 'v1te-kara-v2' => 1] as $slug => $count) {
        $this->get(route('grammar.show', $slug))
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->has('grammar.diagrams', $count));
    }

    $this->get(route('comparisons.show', 'agemasu-kuremasu-moraimasu'))
        ->assertOk()
        ->assertInertia(fn (Assert $page) => $page->has('comparison.diagram.definition.items', 3));
});
