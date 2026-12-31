<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Enums;

/**
 * Grammatical role of one component of a pattern or sentence. The same roles are used by
 * the diagram engine (Phase 2), so a role has one colour everywhere in the UI.
 */
enum ComponentRole: string
{
    case Topic = 'topic';
    case Subject = 'subject';
    case Actor = 'actor';
    case Receiver = 'receiver';
    case Object = 'object';
    case Predicate = 'predicate';
    case Action = 'action';
    case Particle = 'particle';
    case Copula = 'copula';
    case Auxiliary = 'auxiliary';
    case Modifier = 'modifier';
    case Place = 'place';
    case Time = 'time';

    public function label(): string
    {
        return match ($this) {
            self::Topic => 'Chủ đề',
            self::Subject => 'Chủ ngữ',
            self::Actor => 'Người thực hiện',
            self::Receiver => 'Người nhận',
            self::Object => 'Tân ngữ',
            self::Predicate => 'Vị ngữ',
            self::Action => 'Hành động',
            self::Particle => 'Trợ từ',
            self::Copula => 'Từ nối (です)',
            self::Auxiliary => 'Trợ động từ',
            self::Modifier => 'Bổ nghĩa',
            self::Place => 'Nơi chốn',
            self::Time => 'Thời gian',
        };
    }
}
