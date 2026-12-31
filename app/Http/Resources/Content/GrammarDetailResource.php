<?php

declare(strict_types=1);

namespace App\Http\Resources\Content;

use App\Domain\Grammar\Enums\ComponentRole;
use App\Domain\Grammar\Enums\GrammarSectionKey;
use App\Domain\Grammar\Models\GrammarComponent;
use App\Domain\Grammar\Models\GrammarExample;
use App\Domain\Grammar\Models\GrammarFormationRule;
use App\Domain\Grammar\Models\GrammarMistake;
use App\Domain\Grammar\Models\GrammarPoint;
use App\Domain\Grammar\Models\GrammarReference;
use App\Domain\Grammar\Models\GrammarSection;
use App\Domain\Shared\Markdown\SafeMarkdown;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Full grammar lesson. Sections come in the fixed teaching order; their Markdown is
 * rendered to safe HTML here, so the frontend never renders unescaped editor input.
 *
 * Expects: sections, formationRules, components, examples, mistakes, references,
 * relatedGrammar (already filtered to public ones), diagrams (already validated), level,
 * lesson; and the public_comparisons attribute.
 *
 * @mixin GrammarPoint
 */
class GrammarDetailResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        $markdown = app(SafeMarkdown::class);
        $sections = $this->sections->keyBy(fn (GrammarSection $s) => $s->section_key->value);

        // A section that carries structured data (formation table, components, mistakes)
        // is shown even when its prose is empty.
        $orderedSections = [];
        foreach (GrammarSectionKey::cases() as $key) {
            $body = trim((string) $sections->get($key->value)?->body_md);
            if ($body === '' && ! $this->resource->hasStructuredContentFor($key)) {
                continue;
            }
            $orderedSections[] = [
                'key' => $key->value,
                'position' => $key->position(),
                'heading' => $key->heading(),
                'html' => $body === '' ? null : $markdown->toHtml($body),
            ];
        }

        $lesson = $this->lesson !== null && $this->lesson->isPublished() ? $this->lesson : null;

        return [
            'slug' => $this->slug,
            'title_vi' => $this->title_vi,
            'structure_ja' => $this->structure_ja,
            'reading_hiragana' => $this->reading_hiragana,
            'romaji' => $this->romaji,
            'meaning_vi' => $this->meaning_vi,
            'literal_meaning_vi' => $this->literal_meaning_vi,
            'function_vi' => $this->function_vi,
            'speaker_perspective_vi' => $this->speaker_perspective_vi,
            'url' => route('grammar.show', $this->slug),
            'level' => ['code' => $this->level->code, 'title_vi' => $this->level->title_vi, 'url' => route('levels.show', $this->level->slug)],
            'lesson' => $lesson === null ? null : [
                'number' => $lesson->number,
                'title_vi' => $lesson->title_vi,
                'url' => route('lessons.show', [$this->level->slug, $lesson->number]),
            ],
            'sections' => $orderedSections,
            'formation_rules' => $this->formationRules->map(fn (GrammarFormationRule $rule) => [
                'input_form' => $rule->input_form->value,
                'input_label' => $rule->input_form->label(),
                'pattern' => $rule->pattern,
                'example_ja' => $rule->example_ja,
                'note_vi' => $rule->note_vi,
            ])->values(),
            'components' => $this->components->map(fn (GrammarComponent $c) => [
                'text_ja' => $c->text_ja,
                'romaji' => $c->romaji,
                'role' => $c->role->value,
                'role_label' => $c->role->label(),
                'meaning_vi' => $c->meaning_vi,
                'explanation_vi' => $c->explanation_vi,
            ])->values(),
            'examples' => $this->examples->map(fn (GrammarExample $e) => [
                'sentence_ja' => $e->sentence_ja,
                'romaji' => $e->romaji,
                'translation_vi' => $e->translation_vi,
                'note_vi' => $e->note_vi,
                'audio' => $e->publicAudio(),
            ])->values(),
            'mistakes' => $this->mistakes->map(fn (GrammarMistake $m) => [
                'wrong_ja' => $m->wrong_ja,
                'correct_ja' => $m->correct_ja,
                'explanation_vi' => $m->explanation_vi,
            ])->values(),
            'related' => $this->relatedGrammar->map(fn (GrammarPoint $related) => [
                ...GrammarSummaryResource::make($related)->resolve(),
                'relation' => $related->getRelationValue('pivot')?->getAttribute('type'),
            ])->values(),
            'diagrams' => GrammarDiagramResource::collection($this->diagrams)->resolve(),
            'comparisons' => $this->resource->getAttribute('public_comparisons') ?? [],
            'role_labels' => collect(ComponentRole::cases())->mapWithKeys(fn (ComponentRole $r) => [$r->value => $r->label()])->all(),
            'references' => $this->references->map(fn (GrammarReference $r) => [
                'source_title' => $r->source_title,
                'locator' => $r->locator,
                'note' => $r->note,
            ])->values(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
