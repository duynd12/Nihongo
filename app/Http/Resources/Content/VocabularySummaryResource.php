<?php

declare(strict_types=1);

namespace App\Http\Resources\Content;

use App\Domain\Vocabulary\Models\Vocabulary;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Vocabulary */
class VocabularySummaryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'kanji' => $this->kanji,
            'hiragana' => $this->hiragana,
            'katakana' => $this->katakana,
            'romaji' => $this->romaji,
            'meaning_vi' => $this->meaning_vi,
            'word_type' => $this->word_type->value,
            'word_type_label' => $this->word_type->label(),
            'audio' => $this->publicAudio(),
            'url' => route('vocabulary.show', $this->slug),
        ];
    }
}
