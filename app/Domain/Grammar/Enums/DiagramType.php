<?php

declare(strict_types=1);

namespace App\Domain\Grammar\Enums;

/**
 * The diagram types the engine can render. Each has one JSON Schema in
 * resources/diagram-schemas/{value}.json, shared with the frontend validator.
 */
enum DiagramType: string
{
    case ActionFlow = 'action_flow';
    case GrammarStructure = 'grammar_structure';
    case ConjugationFlow = 'conjugation_flow';
    case Comparison = 'comparison';
    case SentenceAnalysis = 'sentence_analysis';
    case Timeline = 'timeline';

    public function label(): string
    {
        return match ($this) {
            self::ActionFlow => 'Hướng của hành động',
            self::GrammarStructure => 'Cấu trúc ngữ pháp',
            self::ConjugationFlow => 'Cách chia',
            self::Comparison => 'So sánh',
            self::SentenceAnalysis => 'Phân tích câu',
            self::Timeline => 'Trình tự thời gian',
        };
    }
}
