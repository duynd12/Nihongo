<?php

declare(strict_types=1);

namespace App\Http\Resources\Content;

use App\Domain\Kanji\Models\Kanji;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Kanji */
class KanjiSummaryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'character' => $this->character,
            'han_viet' => $this->han_viet,
            'meaning_vi' => $this->meaning_vi,
            'url' => route('kanji.show', $this->slug),
        ];
    }
}
