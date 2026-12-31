<?php

declare(strict_types=1);

namespace App\Http\Resources\Content;

use App\Domain\Grammar\Models\GrammarDiagram;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A diagram for the frontend DiagramHost. Only send diagrams that passed
 * DiagramValidator; the frontend validates again before rendering.
 *
 * @mixin GrammarDiagram
 */
class GrammarDiagramResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type->value,
            'type_label' => $this->type->label(),
            'title_vi' => $this->title_vi,
            'caption_vi' => $this->caption_vi,
            'definition' => $this->definition,
        ];
    }
}
