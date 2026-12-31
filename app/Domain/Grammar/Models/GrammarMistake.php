<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Models;

use Illuminate\Database\Eloquent\Attributes\Guarded;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $wrong_ja
 * @property string $correct_ja
 * @property string $explanation_vi
 */
#[Guarded(['id'])]
class GrammarMistake extends Model {}
