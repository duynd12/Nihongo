<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * A citation (source title + location). Never holds copied source text.
 *
 * @property int $id
 * @property string $source_title
 * @property string|null $locator
 * @property string|null $note
 */
#[Guarded(['id'])]
class GrammarReference extends Model {}
